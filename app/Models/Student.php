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
     * Generate next sequential admission number if not provided
     */
    public static function generateAdmissionNumber(): string
    {
        $last = static::orderBy('id', 'desc')->first();
        $nextId = $last ? ($last->id + 1) : 1;

        return 'ADM-'.str_pad($nextId, 5, '0', STR_PAD_LEFT);
    }
}
