<?php

namespace App\Http\Controllers\Teacher;

use App\Http\Controllers\Controller;
use App\Models\Attendance;
use App\Models\ClassRoom;
use App\Models\ClassStudent;
use App\Models\Payment;
use App\Models\Student;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class FeeController extends Controller
{
    /**
     * Display fee tracking list with filters.
     */
    public function index(Request $request): View
    {
        $user = Auth::user();
        $classes = $user->accessibleClassesQuery()->get();
        $classIds = $classes->pluck('id')->toArray();

        $selectedClassId = $request->query('class_id');
        $selectedMonth = $request->query('month', Carbon::now()->format('Y-m'));
        $selectedStatus = $request->query('status', 'all'); // 'all', 'paid', 'pending'

        if ($selectedClassId && in_array((int) $selectedClassId, $classIds, true)) {
            $targetClassIds = [(int) $selectedClassId];
        } elseif ($selectedClassId) {
            abort(403, 'Unauthorized. You do not have access to this class.');
        } else {
            $targetClassIds = $classIds;
        }

        // Query active enrollments for target classes (eager-load teacher to prevent N+1 on reminder messages)
        $enrollmentsQuery = ClassStudent::with(['classRoom.teacher', 'student'])
            ->whereIn('class_id', $targetClassIds)
            ->where('status', 'active');

        $enrollments = $enrollmentsQuery->get();

        // Determine reminder eligibility: post-registration months with >= 2 attended days (normal cycle 4 days)
        $now = Carbon::now();
        $currentMonth = $now->format('Y-m');
        $lastMonth = $now->copy()->subMonth()->format('Y-m');
        $isThirdWeekOrLater = $now->day >= 15;

        $monthsToCheck = array_values(array_unique([$selectedMonth, $lastMonth, $currentMonth]));

        $allRelevantPayments = Payment::with(['student', 'classRoom.teacher'])
            ->whereIn('class_id', $targetClassIds)
            ->whereIn('payment_month', $monthsToCheck)
            ->get();

        // Batch-fetch attended days (present / late) across relevant months to avoid N+1 queries
        $minMonthDate = Carbon::createFromFormat('Y-m', min($monthsToCheck))->startOfMonth()->toDateString();
        $maxMonthDate = Carbon::createFromFormat('Y-m', max($monthsToCheck))->endOfMonth()->toDateString();

        $attendanceCountsByKeyMonth = [];
        if (! empty($targetClassIds)) {
            $relevantAttendances = Attendance::whereIn('class_id', $targetClassIds)
                ->whereIn('status', ['present', 'late'])
                ->whereBetween('date', [$minMonthDate, $maxMonthDate])
                ->get(['class_id', 'student_id', 'date']);

            foreach ($relevantAttendances as $att) {
                $attKey = $att->class_id.'_'.$att->student_id;
                $attMonth = Carbon::parse($att->date)->format('Y-m');
                $attendanceCountsByKeyMonth[$attKey][$attMonth] = ($attendanceCountsByKeyMonth[$attKey][$attMonth] ?? 0) + 1;
            }
        }

        // Payments for the selected billing month
        $payments = $allRelevantPayments
            ->where('payment_month', $selectedMonth)
            ->keyBy(fn (Payment $p): string => $p->class_id.'_'.$p->student_id);

        $lastMonthPayments = $allRelevantPayments
            ->where('payment_month', $lastMonth)
            ->keyBy(fn (Payment $p): string => $p->class_id.'_'.$p->student_id);

        $currentMonthPayments = $allRelevantPayments
            ->where('payment_month', $currentMonth)
            ->keyBy(fn (Payment $p): string => $p->class_id.'_'.$p->student_id);

        // Build courteous reminder queue:
        // Only for non-Free-Card students, on or after their registration month, with >= 2 attended days in that month
        $reminderQueue = collect();
        foreach ($enrollments as $enrollment) {
            if ($enrollment->classRoom->isDailyFee() || $enrollment->isFreeCard()) {
                continue;
            }

            $key = $enrollment->class_id.'_'.$enrollment->student_id;
            $registeredMonth = $enrollment->registeredMonth();
            $lastMonthAttended = (int) ($attendanceCountsByKeyMonth[$key][$lastMonth] ?? 0);
            $currentMonthAttended = (int) ($attendanceCountsByKeyMonth[$key][$currentMonth] ?? 0);

            $lastMonthUnpaid = ($registeredMonth <= $lastMonth)
                && ! $lastMonthPayments->has($key)
                && ($lastMonthAttended >= ClassStudent::MIN_ATTENDANCE_DAYS_FOR_FEE);

            $currentMonthDue = ($registeredMonth <= $currentMonth)
                && ! $currentMonthPayments->has($key)
                && ($currentMonthAttended >= ClassStudent::MIN_ATTENDANCE_DAYS_FOR_FEE);

            if (! $lastMonthUnpaid && ! $currentMonthDue) {
                continue;
            }

            $dueMonths = [];
            if ($lastMonthUnpaid) {
                $dueMonths[] = $lastMonth;
            }
            if ($currentMonthDue) {
                $dueMonths[] = $currentMonth;
            }

            $effectiveFee = $enrollment->effectiveFee($enrollment->classRoom);

            $reminderMessage = Payment::courteousReminderMessage(
                $enrollment->student,
                $enrollment->classRoom,
                $dueMonths,
                $lastMonthUnpaid,
                $currentMonthDue,
                $effectiveFee
            );

            $reminderQueue->push((object) [
                'enrollment' => $enrollment,
                'class' => $enrollment->classRoom,
                'student' => $enrollment->student,
                'due_months' => $dueMonths,
                'due_months_labels' => array_map(fn (string $m): string => Payment::sinhalaMonthLabel($m), $dueMonths),
                'last_month_unpaid' => $lastMonthUnpaid,
                'current_month_third_week_unpaid' => $currentMonthDue,
                'last_month_attended' => $lastMonthAttended,
                'current_month_attended' => $currentMonthAttended,
                'fee_card_type' => $enrollment->fee_card_type ?? ClassStudent::FEE_CARD_FULL,
                'fee_card_label' => $enrollment->feeCardLabel(),
                'effective_fee' => $effectiveFee,
                'amount_due' => round($effectiveFee * count($dueMonths), 2),
                'whatsapp_url' => Payment::courteousReminderWhatsappUrl(
                    $enrollment->student,
                    $enrollment->classRoom,
                    $dueMonths,
                    $lastMonthUnpaid,
                    $currentMonthDue,
                    $effectiveFee
                ),
                'reminder_message' => $reminderMessage,
            ]);
        }

        $reminderByEnrollmentKey = $reminderQueue->keyBy(fn (object $item): string => $item->class->id.'_'.$item->student->id);

        // Compute students with paid/pending/free/not-yet-due status for selected billing month
        $feeRecords = $enrollments->map(function ($enrollment) use ($payments, $selectedMonth, $lastMonth, $currentMonth, $attendanceCountsByKeyMonth) {
            $key = $enrollment->class_id.'_'.$enrollment->student_id;
            $payment = $payments->get($key);
            $effectiveFee = $enrollment->effectiveFee($enrollment->classRoom);
            $attendedDays = (int) ($attendanceCountsByKeyMonth[$key][$selectedMonth] ?? 0);
            $registeredMonth = $enrollment->registeredMonth();
            $isRegisteredForMonth = $registeredMonth <= $selectedMonth;
            $isFreeCard = $enrollment->isFreeCard();
            $isDueForMonth = ! $isFreeCard
                && is_null($payment)
                && $isRegisteredForMonth
                && $attendedDays >= ClassStudent::MIN_ATTENDANCE_DAYS_FOR_FEE;

            $reminderUrl = null;
            if ($isDueForMonth && $enrollment->classRoom->isMonthlyFee()) {
                $isPast = $selectedMonth <= $lastMonth;
                $reminderUrl = Payment::courteousReminderWhatsappUrl(
                    $enrollment->student,
                    $enrollment->classRoom,
                    [$selectedMonth],
                    $isPast,
                    $selectedMonth === $currentMonth,
                    $effectiveFee
                );
            }

            return (object) [
                'enrollment' => $enrollment,
                'class' => $enrollment->classRoom,
                'student' => $enrollment->student,
                'monthly_fee' => $effectiveFee,
                'base_monthly_fee' => (float) $enrollment->classRoom->monthly_fee,
                'fee_card_type' => $enrollment->fee_card_type ?? ClassStudent::FEE_CARD_FULL,
                'fee_card_label' => $enrollment->feeCardLabel(),
                'is_free_card' => $isFreeCard,
                'is_half_card' => $enrollment->isHalfCard(),
                'attended_days' => $attendedDays,
                'is_registered_for_month' => $isRegisteredForMonth,
                'is_due_for_month' => $isDueForMonth,
                'month' => $selectedMonth,
                'is_paid' => ! is_null($payment),
                'payment' => $payment,
                'reminder_url' => $reminderUrl,
            ];
        });

        // Summary figures (based on effective fee for due/paid non-free-card enrollments)
        $totalPotential = $feeRecords->sum(fn ($r) => ($r->is_paid || $r->is_due_for_month) ? $r->monthly_fee : 0);
        $totalCollected = $payments->sum('amount');
        $paidCount = $feeRecords->where('is_paid', true)->count();
        $pendingCount = $feeRecords->where('is_due_for_month', true)->count();

        // Apply status filter if needed
        if ($selectedStatus === 'paid') {
            $feeRecords = $feeRecords->where('is_paid', true);
        } elseif ($selectedStatus === 'pending') {
            $feeRecords = $feeRecords->where('is_due_for_month', true);
        }

        // Recent 10 recorded payments (scoped to accessible classes)
        $recentPayments = Payment::with(['student', 'classRoom'])
            ->whereIn('class_id', $classIds)
            ->latest()
            ->limit(10)
            ->get();

        return view('teacher.fees.index', [
            'classes' => $classes,
            'selectedClassId' => $selectedClassId,
            'selectedMonth' => $selectedMonth,
            'selectedStatus' => $selectedStatus,
            'feeRecords' => $feeRecords,
            'totalPotential' => $totalPotential,
            'totalCollected' => $totalCollected,
            'paidCount' => $paidCount,
            'pendingCount' => $pendingCount,
            'recentPayments' => $recentPayments,
            'enrollments' => $enrollments,
            'reminderQueue' => $reminderQueue,
            'isThirdWeekOrLater' => $isThirdWeekOrLater,
            'lastMonthLabel' => Payment::sinhalaMonthLabel($lastMonth),
            'currentMonthLabel' => Payment::sinhalaMonthLabel($currentMonth),
        ]);
    }

    /**
     * Save cash payment.
     * Simple fee logging modal: Select Student -> Choose Billing Month -> Enter Amount -> Save.
     */
    public function collect(Request $request): RedirectResponse
    {
        $paymentType = $request->input('payment_type', 'monthly');

        $validated = $request->validate([
            'class_id' => ['required', 'exists:classes,id'],
            'student_id' => ['required', 'exists:students,id'],
            'payment_type' => ['nullable', 'in:monthly,daily'],
            'payment_month' => [$paymentType === 'daily' ? 'nullable' : 'required', 'regex:/^\d{4}-(0[1-9]|1[0-2])$/'],
            'amount' => ['required', 'numeric', 'min:0'],
            'paid_date' => ['nullable', 'date'],
            'payment_method' => ['nullable', 'string'],
            'notes' => ['nullable', 'string', 'max:500'],
        ]);

        $teacherId = Auth::user()->effectiveTeacherId();
        $class = ClassRoom::findOrFail($validated['class_id']);
        if (! Auth::user()->canAccessClass($class)) {
            abort(403, 'Unauthorized.');
        }

        $paidDate = ($validated['paid_date'] ?? null) ?: Carbon::today()->toDateString();
        $paymentMonth = $paymentType === 'daily'
            ? Carbon::parse($paidDate)->format('Y-m')
            : $validated['payment_month'];

        // If monthly payment, check if student already paid for this specific month
        if ($paymentType === 'monthly') {
            $existing = Payment::where('class_id', $class->id)
                ->where('student_id', $validated['student_id'])
                ->where('payment_type', 'monthly')
                ->where('payment_month', $paymentMonth)
                ->first();

            if ($existing) {
                return back()->with('error', "Fee has already been recorded for this student for month {$paymentMonth} (Receipt #{$existing->receipt_no}).");
            }
        }

        $receiptNo = Payment::generateReceiptNumber();

        $payment = Payment::create([
            'class_id' => $class->id,
            'student_id' => $validated['student_id'],
            'teacher_id' => $teacherId,
            'collected_by' => Auth::id(),
            'payment_type' => $paymentType,
            'amount' => $validated['amount'],
            'payment_month' => $paymentMonth,
            'paid_date' => $paidDate,
            'receipt_no' => $receiptNo,
            'payment_method' => ($validated['payment_method'] ?? null) ?: 'cash',
            'notes' => ($validated['notes'] ?? null) ?: ($paymentType === 'daily' ? "Daily session fee on {$paidDate}" : null),
        ]);

        $payment->load(['student', 'classRoom.teacher']);

        $redirect = redirect()->route('teacher.fees.receipt', $payment)
            ->with('success', "Cash payment of LKR {$payment->amount} recorded! Receipt: {$payment->receipt_no}");

        if ($whatsAppUrl = $payment->whatsappUrl()) {
            $redirect->with('whatsapp_payment_url', $whatsAppUrl)
                ->with('whatsapp_student_name', $payment->student?->full_name);
        }

        return $redirect;
    }

    /**
     * Printable Receipt and SMS / WhatsApp dispatch view.
     */
    public function receipt(Payment $payment): View
    {
        $payment->load(['classRoom.teacher', 'student']);

        if (! Auth::user()->canAccessClass($payment->classRoom)) {
            abort(403, 'Unauthorized.');
        }

        $messageText = $payment->whatsappMessage();
        $whatsAppUrl = $payment->whatsappUrl();
        $missingMonths = Payment::missingMonthsWithAttendance(
            $payment->class_id,
            $payment->student_id,
            $payment->payment_month
        );

        return view('teacher.fees.receipt', [
            'payment' => $payment,
            'whatsAppUrl' => $whatsAppUrl,
            'messageText' => $messageText,
            'missingMonths' => $missingMonths,
        ]);
    }

    /**
     * AJAX endpoint returning missing/due past months and attendance counts for a student in a class.
     */
    public function dueMonths(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'class_id' => ['required', 'exists:classes,id'],
            'student_id' => ['required', 'exists:students,id'],
            'month' => ['nullable', 'regex:/^\d{4}-(0[1-9]|1[0-2])$/'],
        ]);

        $class = ClassRoom::findOrFail($validated['class_id']);
        if (! Auth::user()->canAccessClass($class)) {
            abort(403, 'Unauthorized.');
        }

        $dueMonths = Payment::missingMonthsWithAttendance(
            (int) $validated['class_id'],
            (int) $validated['student_id'],
            $validated['month'] ?? null
        );

        $enrollment = ClassStudent::where('class_id', $class->id)
            ->where('student_id', $validated['student_id'])
            ->first();

        $effectiveFee = $enrollment ? $enrollment->effectiveFee($class) : (float) $class->monthly_fee;

        return response()->json([
            'due_months' => $dueMonths,
            'count' => count($dueMonths),
            'monthly_fee' => $effectiveFee,
            'base_monthly_fee' => (float) $class->monthly_fee,
            'fee_card_type' => $enrollment?->fee_card_type ?? ClassStudent::FEE_CARD_FULL,
            'fee_card_label' => $enrollment ? $enrollment->feeCardLabel() : 'Full Card',
            'total_due_amount' => round($effectiveFee * count($dueMonths), 2),
        ]);
    }

    /**
     * Revert / void a wrong payment mark.
     */
    public function destroy(Request $request, Payment $payment): RedirectResponse
    {
        if (! Auth::user()->canAccessClass($payment->classRoom)) {
            abort(403, 'Unauthorized.');
        }

        $payment->loadMissing('student');
        $receiptNo = $payment->receipt_no;
        $studentName = $payment->student?->full_name ?? 'Student';
        $classId = $payment->class_id;
        $paymentMonth = $payment->payment_month;

        $payment->delete();

        $message = "Payment {$receiptNo} for {$studentName} ({$paymentMonth}) has been reverted.";

        if ($request->input('redirect_to') === 'fees_index') {
            return redirect()
                ->route('teacher.fees.index', ['class_id' => $classId, 'month' => $paymentMonth])
                ->with('success', $message);
        }

        return back()->with('success', $message);
    }
}
