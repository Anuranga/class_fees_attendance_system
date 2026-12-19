<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class ClassStudent extends Model
{
    use HasFactory;

    protected $table = 'class_student';

    protected $fillable = [
        'class_id',
        'student_id',
        'student_class_uid',
        'qr_token',
        'joined_via',
        'status',
        'fee_card_type',
    ];

    protected $attributes = [
        'fee_card_type' => 'full',
    ];

    public const FEE_CARD_FULL = 'full';

    public const FEE_CARD_HALF = 'half';

    public const FEE_CARD_FREE = 'free';

    public const MIN_ATTENDANCE_DAYS_FOR_FEE = 2;

    public const STANDARD_MONTHLY_DAYS = 4;

    public function isFreeCard(): bool
    {
        return $this->fee_card_type === self::FEE_CARD_FREE;
    }

    public function isHalfCard(): bool
    {
        return $this->fee_card_type === self::FEE_CARD_HALF;
    }

    public function isFullCard(): bool
    {
        return ! $this->isFreeCard() && ! $this->isHalfCard();
    }

    public function feeCardLabel(): string
    {
        return match ($this->fee_card_type) {
            self::FEE_CARD_FREE => 'Free Card',
            self::FEE_CARD_HALF => 'Half Card (50%)',
            default => 'Full Card',
        };
    }

    /**
     * Compute the effective monthly fee for this student's enrollment based on their card type.
     */
    public function effectiveFee(?ClassRoom $classRoom = null): float
    {
        $class = $classRoom ?? $this->classRoom;
        if (! $class) {
            return 0.0;
        }

        if ($this->isFreeCard()) {
            return 0.0;
        }

        $baseFee = (float) $class->monthly_fee;

        if ($this->isHalfCard()) {
            return round($baseFee / 2, 2);
        }

        return $baseFee;
    }

    /**
     * Return the YYYY-MM month when this student was enrolled in the class.
     */
    public function registeredMonth(): string
    {
        return ($this->created_at ? Carbon::parse($this->created_at) : Carbon::now())->format('Y-m');
    }

    public function classRoom(): BelongsTo
    {
        return $this->belongsTo(ClassRoom::class, 'class_id');
    }

    public function student(): BelongsTo
    {
        return $this->belongsTo(Student::class, 'student_id');
    }

    public function attendances(): HasMany
    {
        return $this->hasMany(Attendance::class, 'student_id', 'student_id')
            ->where('class_id', $this->class_id);
    }

    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class, 'student_id', 'student_id')
            ->where('class_id', $this->class_id);
    }

    public function isPaidForMonth(string $month): bool
    {
        return Payment::where('class_id', $this->class_id)
            ->where('student_id', $this->student_id)
            ->where('payment_month', $month)
            ->exists();
    }

    /**
     * Generate a per-class sequential UID starting from 0001 (e.g., CLS-15-STD-0001, CLS-15-STD-0002).
     * Globally unique per class and collision-safe even after student removals.
     */
    public static function generateUid(int $classId, ?int $studentId = null): string
    {
        $prefix = 'CLS-'.$classId.'-STD-';

        $existingUids = static::where('class_id', $classId)
            ->pluck('student_class_uid');

        $maxSeq = 0;
        foreach ($existingUids as $uid) {
            if (preg_match('/^CLS-'.$classId.'-STD-(\d+)$/', (string) $uid, $matches)) {
                $maxSeq = max($maxSeq, (int) $matches[1]);
            }
        }

        $nextSeq = max($maxSeq, $existingUids->count()) + 1;

        do {
            $candidate = $prefix.str_pad((string) $nextSeq, 4, '0', STR_PAD_LEFT);
            $nextSeq++;
        } while (static::where('student_class_uid', $candidate)->exists());

        return $candidate;
    }

    public static function generateQrToken(): string
    {
        return (string) Str::uuid();
    }
}
