<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable, SoftDeletes;

    public const ROLE_SUPER_ADMIN = 'super_admin';

    public const ROLE_DIRECTOR = 'unit_director';

    public const ROLE_OFFICE_HEAD = 'office_head';

    public const ROLE_STAFF = 'staff';

    public const STATUS_PENDING = 'pending';

    public const STATUS_ACTIVE = 'active';

    public const STATUS_REJECTED = 'rejected';

    public const STATUS_INACTIVE = 'inactive';

    public const ROLES = [self::ROLE_DIRECTOR, self::ROLE_OFFICE_HEAD, self::ROLE_STAFF];

    protected $fillable = [
        'office_id',
        'name',
        'email',
        'password',
        'role',
        'status',
        'rejection_reason',
        'contact_number',
        'employment_status',
        'job_function',
        'notify_email',
        'notify_system',
    ];

    protected $hidden = ['password', 'remember_token'];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'notify_email' => 'boolean',
            'notify_system' => 'boolean',
        ];
    }

    protected function officeCode(): Attribute
    {
        return Attribute::get(fn () => strtoupper((string) ($this->office?->code ?? 'SDU')));
    }

    public function office(): BelongsTo
    {
        return $this->belongsTo(Office::class);
    }

    public function trainingRecords(): HasMany
    {
        return $this->hasMany(TrainingRecord::class);
    }

    public function assignedAssignments(): HasMany
    {
        return $this->hasMany(Assignment::class, 'assigned_by');
    }

    public function assignmentAssignees(): HasMany
    {
        return $this->hasMany(AssignmentAssignee::class);
    }

    public function recordedEvaluations(): HasMany
    {
        return $this->hasMany(TrainingEvaluation::class, 'recorded_by');
    }

    public function createdPartners(): HasMany
    {
        return $this->hasMany(PartnerInstitution::class, 'created_by');
    }

    public function sentNotifications(): HasMany
    {
        return $this->hasMany(Notification::class, 'sender_id');
    }

    public function actionHistory(): HasMany
    {
        return $this->hasMany(ActionHistory::class);
    }

    public function isSuperAdmin(): bool
    {
        return $this->role === self::ROLE_SUPER_ADMIN;
    }

    public function isDirector(): bool
    {
        return $this->role === self::ROLE_DIRECTOR;
    }

    public function isOfficeHead(): bool
    {
        return $this->role === self::ROLE_OFFICE_HEAD;
    }

    public function isStaff(): bool
    {
        return $this->role === self::ROLE_STAFF;
    }

    public function dashboardRoute(): string
    {
        return match ($this->role) {
            self::ROLE_SUPER_ADMIN => 'superadmin.accounts',
            self::ROLE_DIRECTOR => 'unit-director.dashboard',
            self::ROLE_OFFICE_HEAD => 'office-head.dashboard',
            default => 'staff.dashboard',
        };
    }
}
