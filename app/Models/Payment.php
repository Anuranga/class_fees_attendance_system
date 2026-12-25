<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;

class Payment extends Model
{
    use HasFactory;

    protected $table = 'payments';

    protected $attributes = [
        'payment_type' => 'monthly',
        'payment_method' => 'cash',
    ];

    protected $fillable = [
        'class_id',
        'student_id',
        'teacher_id',
        'payment_type',
        'collected_by',
        'amount',
        'payment_month',
        'paid_date',
        'receipt_no',
        'payment_method',
        'notes',
    ];

    protected $casts = [
        'amount' => 'decimal:2',
        'paid_date' => 'date',
    ];

    public function classRoom(): BelongsTo
    {
        return $this->belongsTo(ClassRoom::class, 'class_id');
    }

    public function student(): BelongsTo
    {
        return $this->belongsTo(Student::class, 'student_id');
    }

    public function teacher(): BelongsTo
    {
        return $this->belongsTo(User::class, 'teacher_id');
    }

    public function collector(): BelongsTo
    {
        return $this->belongsTo(User::class, 'collected_by');
    }

    public function isDaily(): bool
    {
        return $this->payment_type === 'daily';
    }

    public function isMonthly(): bool
    {
        return $this->payment_type !== 'daily';
    }

    public static function generateReceiptNumber(): string
    {
        return 'RCP-'.date('Ym').'-'.strtoupper(Str::random(6));
    }

    /**
     * Format a YYYY-MM string into a natural Sinhala month label (e.g., "2026 දෙසැම්බර්").
     */
    public static function sinhalaMonthLabel(string $yearMonth): string
    {
        $sinhalaMonths = [
            1 => 'ජනවාරි',
            2 => 'පෙබරවාරි',
            3 => 'මාර්තු',
            4 => 'අප්‍රේල්',
            5 => 'මැයි',
            6 => 'ජූනි',
            7 => 'ජූලි',
            8 => 'අගෝස්තු',
            9 => 'සැප්තැම්බර්',
            10 => 'ඔක්තෝබර්',
            11 => 'නොවැම්බර්',
            12 => 'දෙසැම්බර්',
        ];

        try {
            $carbon = Carbon::createFromFormat('Y-m', $yearMonth);
            $monthName = $sinhalaMonths[$carbon->month] ?? $carbon->format('F');

            return $carbon->year.' '.$monthName;
        } catch (\Throwable) {
            return $yearMonth;
        }
    }

    /**
     * Build a respectful Sinhala WhatsApp payment received confirmation message for this receipt.
     */
    public function whatsappMessage(): string
    {
        $this->loadMissing(['student', 'classRoom.teacher']);

        $studentName = $this->student?->full_name ?? 'ශිෂ්‍යයා';
        $studentPossessive = $this->student ? $this->student->sinhalaStudentPossessive() : 'සිසුවාගේ';
        $salutation = $this->student ? $this->student->sinhalaSalutation() : 'ආදරණීය දෙමාපිය / ශිෂ්‍යයා වෙත';
        $className = $this->classRoom?->name ?? 'පන්තිය';
        $amount = number_format((float) $this->amount, 2);
        $receiptNo = $this->receipt_no;
        $teacherName = $this->classRoom?->teacher?->name ?? 'ගුරුභවතා';
        $paidDateStr = $this->paid_date ? $this->paid_date->format('Y-m-d') : date('Y-m-d');

        if ($this->isDaily()) {
            $periodSentence = "{$paidDateStr} දින පන්ති ගාස්තුව";
        } else {
            $monthLabel = self::sinhalaMonthLabel($this->payment_month);
            $periodSentence = "{$monthLabel} මාසික පන්ති ගාස්තුව";
        }

        return "✅ *පන්ති ගාස්තු ගෙවීමේ රිසිට්පත*\n\n"
            ."{$salutation},\n\n"
            ."*{$studentName}* {$studentPossessive} *{$className}* පන්තිය සඳහා {$periodSentence} ලෙස *රු. {$amount}* මුදලක් සාර්ථකව ලැබුණු බව ගෞරවයෙන් දැනුම් දෙමු.\n\n"
            ."📄 රිසිට්පත් අංකය: {$receiptNo}\n"
            ."📅 දිනය: {$paidDateStr}\n"
            ."👨‍🏫 ගුරුභවතා: {$teacherName}\n\n"
            .'ඔබගේ කාරුණික සහයෝගයට හදපිරි ස්තූතියි! 🙏';
    }

    /**
     * Generate a direct wa.me URL if the student has a valid WhatsApp number.
     */
    public function whatsappUrl(): ?string
    {
        $this->loadMissing('student');

        $phone = $this->student?->whatsapp_phone;
        if (! $phone) {
            return null;
        }

        return "https://wa.me/{$phone}?text=".rawurlencode($this->whatsappMessage());
    }

    /**
     * Build a courteous, honorable Sinhala fee payment reminder message.
     *
     * @param  array<int, string>  $dueMonths  List of YYYY-MM billing months due
     */
    public static function courteousReminderMessage(
        Student $student,
        ClassRoom $class,
        array $dueMonths,
        bool $includesLastMonth = false,
        bool $includesThirdWeekCurrent = false,
        ?float $customMonthlyFee = null
    ): string {
        $class->loadMissing('teacher');

        $studentName = $student->full_name;
        $studentPossessive = $student->sinhalaStudentPossessive();
        $salutation = $student->sinhalaSalutation();
        $className = $class->name;
        $feeAmount = $customMonthlyFee !== null ? $customMonthlyFee : (float) $class->monthly_fee;
        $amount = number_format($feeAmount, 2);
        $teacherName = $class->teacher?->name ?? 'ගුරුභවතා';

        $monthLabels = array_map(fn (string $m): string => self::sinhalaMonthLabel($m), $dueMonths);
        $monthsText = implode(' සහ ', $monthLabels);

        if ($includesLastMonth && $includesThirdWeekCurrent) {
            $body = "*{$studentName}* {$studentPossessive} *{$className}* පන්තියේ පසුගිය මාසය සහ මෙම මාසය (*{$monthsText}*) සඳහා වන මාසික පන්ති ගාස්තු (මාසිකව *රු. {$amount}*) තවමත් අපගේ වාර්තාවල සටහන් වී නොමැති බව කාරුණිකව හා ගෞරවයෙන් සිහිපත් කරමු.\n\n"
                .'මෙම මාසයේ තෙවන සතියට පැමිණ ඇති බැවින්, ඉදිරි පන්ති දිනයේදී හෝ ඔබට පහසු අවස්ථාවක එම ගාස්තු ගෙවා නිම කිරීමට කාරුණික වන ලෙස ගෞරවයෙන් ඉල්ලා සිටිමු.';
        } elseif ($includesLastMonth) {
            $body = "*{$studentName}* {$studentPossessive} *{$className}* පන්තියේ පසුගිය මාසය (*{$monthsText}*) සඳහා වන පන්ති ගාස්තුව (*රු. {$amount}*) තවමත් අපගේ වාර්තාවල සටහන් වී නොමැති බව කාරුණිකව හා ගෞරවයෙන් සිහිපත් කරමු.\n\n"
                .'ඉදිරි පන්ති දිනයේදී හෝ ඔබට පහසු අවස්ථාවක එම ගාස්තුව ගෙවා නිම කිරීමට කාරුණික වන ලෙස ගෞරවයෙන් ඉල්ලා සිටිමු.';
        } else {
            $body = "*{$studentName}* {$studentPossessive} *{$className}* පන්තියේ මෙම මාසය (*{$monthsText}*) සඳහා වන පන්ති ගාස්තුව (*රු. {$amount}*) ගෙවීම පිළිබඳව කාරුණිකව හා ගෞරවයෙන් සිහිපත් කරමු.\n\n"
                .'මෙම මාසයේ තෙවන සතියට පැමිණ ඇති බැවින්, ඉදිරි පන්ති දිනයේදී හෝ ඔබට පහසු අවස්ථාවක එම ගාස්තුව ගෙවා නිම කිරීමට කාරුණික වන ලෙස ගෞරවයෙන් ඉල්ලා සිටිමු.';
        }

        return "🙏 *පන්ති ගාස්තු පිළිබඳ කාරුණික සිහිකැඳවීමයි*\n\n"
            ."{$salutation},\n\n"
            ."{$body}\n\n"
            ."_(යම් හෙයකින් ඔබ දැනටමත් මෙම ගාස්තුව ගෙවා ඇත්නම්, කරුණාකර මෙම පණිවිඩය නොසලකා හරින්න.)_\n\n"
            ."👨‍🏫 ගුරුභවතා: {$teacherName}\n"
            .'ඔබගේ වටිනා සහයෝගයට හදපිරි ස්තූතියි! 🙏';
    }

    /**
     * Generate a direct wa.me URL for a courteous Sinhala fee reminder, or null if no WhatsApp number.
     *
     * @param  array<int, string>  $dueMonths
     */
    public static function courteousReminderWhatsappUrl(
        Student $student,
        ClassRoom $class,
        array $dueMonths,
        bool $includesLastMonth = false,
        bool $includesThirdWeekCurrent = false,
        ?float $customMonthlyFee = null
    ): ?string {
        $phone = $student->whatsapp_phone;
        if (! $phone) {
            return null;
        }

        $message = self::courteousReminderMessage($student, $class, $dueMonths, $includesLastMonth, $includesThirdWeekCurrent, $customMonthlyFee);

        return "https://wa.me/{$phone}?text=".rawurlencode($message);
    }

    /**
     * Find past unpaid (due/missing) monthly fee months for a student in a class,
     * along with how many days the student attended in each due month and a direct
     * link to inspect that month's attendance calendar.
     *
     * @return array<int, array{month: string, label: string, sinhala_label: string, attended_days: int, attendance_url: string}>
     */
    public static function missingMonthsWithAttendance(int $classId, int $studentId, ?string $beforeMonth = null): array
    {
        $class = ClassRoom::find($classId);
        if (! $class || $class->isDailyFee()) {
            return [];
        }

        $enrollment = ClassStudent::where('class_id', $classId)
            ->where('student_id', $studentId)
            ->first();

        if (! $enrollment || $enrollment->isFreeCard()) {
            return [];
        }

        try {
            $beforeCarbon = $beforeMonth
                ? Carbon::createFromFormat('Y-m', $beforeMonth)->startOfMonth()
                : Carbon::now()->startOfMonth();
        } catch (\Throwable) {
            $beforeCarbon = Carbon::now()->startOfMonth();
        }

        // Pull attendance dates once to count attended days per month
        $attendanceDates = Attendance::where('class_id', $classId)
            ->where('student_id', $studentId)
            ->whereIn('status', ['present', 'late'])
            ->pluck('date')
            ->map(fn ($d): string => Carbon::parse($d)->format('Y-m'));

        $attendedCountsByMonth = $attendanceDates->countBy();

        // Only evaluate months on or after the student's registration month
        $startMonth = ($enrollment->created_at ? Carbon::parse($enrollment->created_at) : Carbon::now())->startOfMonth();
        $twelveMonthsAgo = $beforeCarbon->copy()->subMonths(12);
        if ($startMonth->lt($twelveMonthsAgo)) {
            $startMonth = $twelveMonthsAgo;
        }

        if ($startMonth->gte($beforeCarbon)) {
            return [];
        }

        $paidMonths = self::where('class_id', $classId)
            ->where('student_id', $studentId)
            ->where('payment_type', 'monthly')
            ->pluck('payment_month')
            ->flip();

        $dueMonths = [];
        $cursor = $startMonth->copy();

        while ($cursor->lt($beforeCarbon)) {
            $monthKey = $cursor->format('Y-m');
            $attendedDays = (int) ($attendedCountsByMonth->get($monthKey, 0));

            if (! $paidMonths->has($monthKey) && $attendedDays >= ClassStudent::MIN_ATTENDANCE_DAYS_FOR_FEE) {
                $dueMonths[] = [
                    'month' => $monthKey,
                    'label' => $cursor->format('F Y'),
                    'sinhala_label' => self::sinhalaMonthLabel($monthKey),
                    'attended_days' => $attendedDays,
                    'attendance_url' => route('teacher.classes.students.attendance', [
                        'class' => $classId,
                        'student' => $studentId,
                        'month' => $monthKey,
                    ]),
                ];
            }
            $cursor->addMonth();
        }

        return $dueMonths;
    }
}
