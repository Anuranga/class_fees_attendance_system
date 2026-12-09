<?php

namespace App\Http\Controllers\Teacher;

use App\Http\Controllers\Controller;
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

        // Determine reminder eligibility: Last Month unpaid OR (3rd Week+ of Current Month AND Current Month unpaid)
        $now = Carbon::now();
        $currentMonth = $now->format('Y-m');
        $lastMonth = $now->copy()->subMonth()->format('Y-m');
        $isThirdWeekOrLater = $now->day >= 15;

        $monthsToCheck = array_values(array_unique([$selectedMonth, $lastMonth, $currentMonth]));

        $allRelevantPayments = Payment::with(['student', 'classRoom.teacher'])
            ->whereIn('class_id', $targetClassIds)
            ->whereIn('payment_month', $monthsToCheck)
            ->get();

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

        // Build courteous reminder queue (last month unpaid OR 3rd week+ current month unpaid)
        $reminderQueue = collect();
        foreach ($enrollments as $enrollment) {
            if ($enrollment->classRoom->isDailyFee()) {
                continue;
            }

            $key = $enrollment->class_id.'_'.$enrollment->student_id;
            $lastMonthUnpaid = ! $lastMonthPayments->has($key);
            $currentMonthThirdWeekUnpaid = $isThirdWeekOrLater && ! $currentMonthPayments->has($key);

            if (! $lastMonthUnpaid && ! $currentMonthThirdWeekUnpaid) {
                continue;
            }

            $dueMonths = [];
            if ($lastMonthUnpaid) {
                $dueMonths[] = $lastMonth;
            }
            if ($currentMonthThirdWeekUnpaid) {
                $dueMonths[] = $currentMonth;
            }

            $reminderMessage = Payment::courteousReminderMessage(
                $enrollment->student,
                $enrollment->classRoom,
                $dueMonths,
                $lastMonthUnpaid,
                $currentMonthThirdWeekUnpaid
            );

            $reminderQueue->push((object) [
                'enrollment' => $enrollment,
                'class' => $enrollment->classRoom,
                'student' => $enrollment->student,
                'due_months' => $dueMonths,
                'due_months_labels' => array_map(fn (string $m): string => Payment::sinhalaMonthLabel($m), $dueMonths),
                'last_month_unpaid' => $lastMonthUnpaid,
                'current_month_third_week_unpaid' => $currentMonthThirdWeekUnpaid,
                'amount_due' => (float) $enrollment->classRoom->monthly_fee * count($dueMonths),
                'whatsapp_url' => Payment::courteousReminderWhatsappUrl(
                    $enrollment->student,
                    $enrollment->classRoom,
                    $dueMonths,
                    $lastMonthUnpaid,
                    $currentMonthThirdWeekUnpaid
                ),
                'reminder_message' => $reminderMessage,
            ]);
        }

        $reminderByEnrollmentKey = $reminderQueue->keyBy(fn (object $item): string => $item->class->id.'_'.$item->student->id);

        // Compute students with paid/pending status
        $feeRecords = $enrollments->map(function ($enrollment) use ($payments, $selectedMonth, $lastMonth, $currentMonth, $isThirdWeekOrLater, $reminderByEnrollmentKey) {
            $key = $enrollment->class_id.'_'.$enrollment->student_id;
            $payment = $payments->get($key);

            $reminderUrl = null;
            if (is_null($payment) && $enrollment->classRoom->isMonthlyFee()) {
                if ($selectedMonth <= $lastMonth) {
                    $reminderUrl = Payment::courteousReminderWhatsappUrl(
                        $enrollment->student,
                        $enrollment->classRoom,
                        [$selectedMonth],
                        true,
                        false
                    );
                } elseif ($selectedMonth === $currentMonth && $isThirdWeekOrLater) {
                    $reminderUrl = Payment::courteousReminderWhatsappUrl(
                        $enrollment->student,
                        $enrollment->classRoom,
                        [$currentMonth],
                        false,
                        true
                    );
                } elseif ($reminderByEnrollmentKey->has($key)) {
                    $reminderUrl = $reminderByEnrollmentKey->get($key)->whatsapp_url;
                }
            }

            return (object) [
                'enrollment' => $enrollment,
                'class' => $enrollment->classRoom,
                'student' => $enrollment->student,
                'monthly_fee' => $enrollment->classRoom->monthly_fee,
                'month' => $selectedMonth,
                'is_paid' => ! is_null($payment),
                'payment' => $payment,
                'reminder_url' => $reminderUrl,
            ];
        });

        // Apply status filter if needed
        if ($selectedStatus === 'paid') {
            $feeRecords = $feeRecords->where('is_paid', true);
        } elseif ($selectedStatus === 'pending') {
            $feeRecords = $feeRecords->where('is_paid', false);
        }

        // Summary figures
        $totalPotential = $enrollments->sum(fn ($e) => $e->classRoom->monthly_fee);
        $totalCollected = $payments->sum('amount');
        $paidCount = $payments->count();
        $pendingCount = max(0, $enrollments->count() - $paidCount);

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

        return response()->json([
            'due_months' => $dueMonths,
            'count' => count($dueMonths),
            'monthly_fee' => (float) $class->monthly_fee,
            'total_due_amount' => round((float) $class->monthly_fee * count($dueMonths), 2),
        ]);
    }

    /**
     * Delete or void a payment.
     */
    public function destroy(Payment $payment): RedirectResponse
    {
        if (! Auth::user()->canAccessClass($payment->classRoom)) {
            abort(403, 'Unauthorized.');
        }

        $receiptNo = $payment->receipt_no;
        $payment->delete();

        return back()->with('info', "Payment {$receiptNo} has been voided/deleted.");
    }
}
