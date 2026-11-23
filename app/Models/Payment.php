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
     * Build a clean WhatsApp payment confirmation message for this receipt.
     */
    public function whatsappMessage(): string
    {
        $this->loadMissing(['student', 'classRoom.teacher']);

        $studentName = $this->student?->full_name ?? 'Student';
        $className = $this->classRoom?->name ?? 'Class';
        $amount = number_format((float) $this->amount, 2);
        $receiptNo = $this->receipt_no;
        $teacherName = $this->classRoom?->teacher?->name ?? 'Instructor';

        $periodLabel = $this->isDaily()
            ? 'Daily Session ('.($this->paid_date ? $this->paid_date->format('M d, Y') : date('M d, Y')).')'
            : Carbon::createFromFormat('Y-m', $this->payment_month)->format('F Y');

        return "Payment Receipt Notification:\n"
            ."Dear Student / Parent,\n"
            ."We have received LKR {$amount} ({$this->payment_method}) for {$studentName} ({$className}) - {$periodLabel}.\n"
            ."Receipt No: {$receiptNo}\n"
            ."Instructor: {$teacherName}\n"
            .'Thank you!';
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
}
