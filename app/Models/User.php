<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    public const THEME_PALETTES = [
        'indigo' => [
            'label' => 'Royal Indigo',
            'primary' => '#4f46e5',
            'hover' => '#4338ca',
            'soft' => '#eef2ff',
            'gradient' => 'linear-gradient(135deg, #4f46e5 0%, #7c3aed 100%)',
        ],
        'blue' => [
            'label' => 'Ocean Blue',
            'primary' => '#2563eb',
            'hover' => '#1d4ed8',
            'soft' => '#eff6ff',
            'gradient' => 'linear-gradient(135deg, #2563eb 0%, #0284c7 100%)',
        ],
        'emerald' => [
            'label' => 'Forest Emerald',
            'primary' => '#059669',
            'hover' => '#047857',
            'soft' => '#ecfdf5',
            'gradient' => 'linear-gradient(135deg, #059669 0%, #0d9488 100%)',
        ],
        'teal' => [
            'label' => 'Deep Teal',
            'primary' => '#0d9488',
            'hover' => '#0f766e',
            'soft' => '#f0fdfa',
            'gradient' => 'linear-gradient(135deg, #0d9488 0%, #0891b2 100%)',
        ],
        'purple' => [
            'label' => 'Vibrant Purple',
            'primary' => '#7c3aed',
            'hover' => '#6d28d9',
            'soft' => '#f5f3ff',
            'gradient' => 'linear-gradient(135deg, #7c3aed 0%, #9333ea 100%)',
        ],
        'rose' => [
            'label' => 'Crimson Rose',
            'primary' => '#e11d48',
            'hover' => '#be123c',
            'soft' => '#fff1f2',
            'gradient' => 'linear-gradient(135deg, #e11d48 0%, #db2777 100%)',
        ],
        'amber' => [
            'label' => 'Warm Amber',
            'primary' => '#d97706',
            'hover' => '#b45309',
            'soft' => '#fffbeb',
            'gradient' => 'linear-gradient(135deg, #d97706 0%, #ea580c 100%)',
        ],
        'slate' => [
            'label' => 'Classic Slate',
            'primary' => '#334155',
            'hover' => '#1e293b',
            'soft' => '#f1f5f9',
            'gradient' => 'linear-gradient(135deg, #334155 0%, #0f172a 100%)',
        ],
    ];

    protected $attributes = [
        'role' => 'teacher',
        'status' => 'active',
        'theme_color' => 'indigo',
    ];

    protected $fillable = [
        'name',
        'email',
        'profile_photo_path',
        'brand_name',
        'theme_color',
        'password',
        'role',
        'status',
        'teacher_id',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    public function isTeacher(): bool
    {
        return $this->role === 'teacher';
    }

    public function isAssistant(): bool
    {
        return $this->role === 'assistant';
    }

    public function isActive(): bool
    {
        if ($this->isAdmin()) {
            return true;
        }

        return ($this->status ?? 'active') === 'active';
    }

    public function isBlocked(): bool
    {
        return $this->status === 'blocked';
    }

    public function isInactive(): bool
    {
        return $this->status === 'inactive';
    }

    public function isPending(): bool
    {
        return $this->status === 'pending';
    }

    public function effectiveTeacherId(): int
    {
        return $this->isAssistant() ? (int) $this->teacher_id : (int) $this->id;
    }

    public function effectiveTeacher(): ?User
    {
        return $this->isAssistant() ? $this->teacher : $this;
    }

    /**
     * Resolve the active theme palette for this user (assistants inherit their teacher's theme).
     *
     * @return array{label: string, primary: string, hover: string, soft: string, gradient: string}
     */
    public function themePalette(): array
    {
        $owner = $this->effectiveTeacher() ?? $this;
        $key = $owner->theme_color ?: 'indigo';

        return self::THEME_PALETTES[$key] ?? self::THEME_PALETTES['indigo'];
    }

    public function getProfilePhotoUrlAttribute(): ?string
    {
        if (empty($this->profile_photo_path)) {
            return null;
        }

        $path = ltrim($this->profile_photo_path, '/');
        if (str_starts_with($path, 'storage/')) {
            $path = substr($path, 8);
        }

        return asset('storage/'.$path);
    }

    public function displayBrandName(): string
    {
        $owner = $this->effectiveTeacher() ?? $this;

        return trim((string) ($owner->brand_name ?: '')) ?: 'Class Portal';
    }

    public function teacher(): BelongsTo
    {
        return $this->belongsTo(User::class, 'teacher_id');
    }

    public function assistants(): HasMany
    {
        return $this->hasMany(User::class, 'teacher_id');
    }

    public function classes(): HasMany
    {
        return $this->hasMany(ClassRoom::class, 'teacher_id');
    }

    public function assignedClasses(): BelongsToMany
    {
        return $this->belongsToMany(ClassRoom::class, 'assistant_class', 'user_id', 'class_id')
            ->withTimestamps();
    }

    /**
     * Get the Eloquent query builder for classes this user is allowed to access.
     */
    public function accessibleClassesQuery(): Builder
    {
        if ($this->isAssistant()) {
            $assignedIds = $this->assignedClasses()->pluck('classes.id')->toArray();

            return ClassRoom::where('teacher_id', $this->effectiveTeacherId())
                ->whereIn('classes.id', $assignedIds);
        }

        return ClassRoom::where('teacher_id', $this->effectiveTeacherId());
    }

    /**
     * Get the array of class IDs this user is allowed to access.
     *
     * @return array<int, int>
     */
    public function accessibleClassIds(): array
    {
        return $this->accessibleClassesQuery()->pluck('classes.id')->toArray();
    }

    /**
     * Determine whether this user can access a specific class.
     */
    public function canAccessClass(ClassRoom $class): bool
    {
        if ($this->isAdmin()) {
            return true;
        }

        if ($class->teacher_id !== $this->effectiveTeacherId()) {
            return false;
        }

        if ($this->isAssistant()) {
            return $this->assignedClasses()->where('classes.id', $class->id)->exists();
        }

        return true;
    }

    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class, 'teacher_id');
    }

    public function attendancesMarked(): HasMany
    {
        return $this->hasMany(Attendance::class, 'marked_by');
    }
}
