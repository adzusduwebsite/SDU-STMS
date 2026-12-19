<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class AssignmentAssignee extends Model
{
    public const STATUS_PENDING = 'pending';

    public const STATUS_AWAITING = 'awaiting_certificate';

    public const STATUS_COMPLETED = 'completed';

    public const STATUS_CANCELLED = 'cancelled';

    public const STATUS_OVERDUE = 'overdue';

    protected $fillable = [
        'assignment_id',
        'user_id',
        'role',
        'status',
        'status_updated_at',
    ];

    protected function casts(): array
    {
        return [
            'status_updated_at' => 'datetime',
        ];
    }

    public function assignment(): BelongsTo
    {
        return $this->belongsTo(Assignment::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function certificate(): HasOne
    {
        return $this->hasOne(Certificate::class);
    }

    public function effectiveStatus(): string
    {
        if (in_array($this->status, [self::STATUS_COMPLETED, self::STATUS_CANCELLED], true)) {
            return $this->status;
        }

        $deadline = $this->assignment?->deadline;

        if ($deadline && now()->greaterThan(Carbon::parse($deadline)->addDays(7)->endOfDay())) {
            return self::STATUS_OVERDUE;
        }

        return $this->status;
    }

    public function isOverdue(): bool
    {
        return $this->effectiveStatus() === self::STATUS_OVERDUE;
    }
}
