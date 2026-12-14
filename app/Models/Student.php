<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Student extends Model
{
    use HasFactory;

    protected $fillable = [
        'admission_number',
        'full_name',
        'gender',
        'photo_path',
        'contact_number',
        'guardian_name',
        'guardian_phone',
    ];

    protected $appends = [
        'avatar_url',
    ];

    /**
     * Get the student's avatar image URL.
     * Falls back to high-res male or female vector illustration if no photo was uploaded.
     */
    public function getAvatarUrlAttribute(): string
    {
        if (! empty($this->photo_path)) {
            $path = ltrim($this->photo_path, '/');
            if (str_starts_with($path, 'storage/')) {
                $path = substr($path, 8);
            }

            return asset('storage/'.$path);
        }

        if (strtolower((string) $this->gender) === 'female') {
            return asset('images/avatars/female.svg');
        }

        return asset('images/avatars/male.svg');
    }

    public function isFemale(): bool
    {
        return strtolower((string) $this->gender) === 'female';
    }

    public function isMale(): bool
    {
        return ! $this->isFemale();
    }

    public function classes(): BelongsToMany
    {
        return $this->belongsToMany(ClassRoom::class, 'class_student', 'student_id', 'class_id')
            ->withPivot(['id', 'student_class_uid', 'qr_token', 'joined_via', 'status', 'created_at', 'updated_at'])
            ->withTimestamps();
    }

    public function enrollments(): HasMany
    {
        return $this->hasMany(ClassStudent::class, 'student_id');
    }

    public function attendances(): HasMany
    {
        return $this->hasMany(Attendance::class, 'student_id');
    }

    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class, 'student_id');
    }

    public function paperMarks(): HasMany
    {
        return $this->hasMany(PaperMark::class, 'student_id');
    }

    /**
     * Resolve and normalize the student's WhatsApp number for wa.me links.
     * Prefers contact_number (Contact/WhatsApp), falling back to guardian_phone.
     */
    public function getWhatsappPhoneAttribute(): ?string
    {
        $raw = trim((string) ($this->contact_number ?: $this->guardian_phone ?: ''));
        $digits = preg_replace('/\D+/', '', $raw);

        if (! $digits || strlen($digits) < 7) {
            return null;
        }

        // Convert Sri Lankan local mobile/landline format (07XXXXXXXX -> 947XXXXXXXX)
        if (str_starts_with($digits, '0') && strlen($digits) === 10) {
            return '94'.substr($digits, 1);
        }

        if (strlen($digits) === 9 && str_starts_with($digits, '7')) {
            return '94'.$digits;
        }

        return $digits;
    }

    public function hasWhatsappNumber(): bool
    {
        return $this->whatsapp_phone !== null;
    }

    /**
     * Generate next sequential student registration/admission number.
     * When $teacherId is provided, numbering starts at 0001 for that specific teacher
     * (e.g., T5-0001, T5-0002, ...) so every teacher's students start from 1 and remain globally unique.
     */
    public static function generateAdmissionNumber(?int $teacherId = null): string
    {
        if ($teacherId !== null) {
            $prefix = 'T'.$teacherId.'-';

            // Count highest existing sequence number for this teacher's prefix
            $existingNumbers = static::where('admission_number', 'like', $prefix.'%')
                ->pluck('admission_number');

            $maxSeq = 0;
            foreach ($existingNumbers as $num) {
                if (preg_match('/^T'.$teacherId.'-(\d+)$/', (string) $num, $matches)) {
                    $maxSeq = max($maxSeq, (int) $matches[1]);
                }
            }

            // Also ensure sequence is at least the count of unique students enrolled in this teacher's classes
            $teacherClassIds = ClassRoom::where('teacher_id', $teacherId)->pluck('id');
            $teacherStudentCount = $teacherClassIds->isNotEmpty()
                ? ClassStudent::whereIn('class_id', $teacherClassIds)->distinct('student_id')->count('student_id')
                : 0;

            $nextSeq = max($maxSeq, $teacherStudentCount) + 1;

            do {
                $candidate = $prefix.str_pad((string) $nextSeq, 4, '0', STR_PAD_LEFT);
                $nextSeq++;
            } while (static::where('admission_number', $candidate)->exists());

            return $candidate;
        }

        $last = static::orderBy('id', 'desc')->first();
        $nextId = $last ? ($last->id + 1) : 1;

        do {
            $candidate = 'ADM-'.str_pad((string) $nextId, 5, '0', STR_PAD_LEFT);
            $nextId++;
        } while (static::where('admission_number', $candidate)->exists());

        return $candidate;
    }
}
