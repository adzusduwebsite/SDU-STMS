<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Notification extends Model
{
    public const SCOPES = [
        'all_users',
        'all_staff',
        'all_office_heads',
        'office',
        'office_staff',
        'user',
        'director',
    ];

    public const TYPES = [
        'announcement',
        'account_status',
        'assignment',
        'certificate_upload',
        'partner_expiry',
        'deadline',
    ];

    protected $fillable = [
        'sender_id',
        'type',
        'title',
        'message',
        'recipient_scope',
        'recipient_user_id',
        'recipient_office_id',
    ];

    public function sender(): BelongsTo
    {
        return $this->belongsTo(User::class, 'sender_id');
    }

    public function recipientUser(): BelongsTo
    {
        return $this->belongsTo(User::class, 'recipient_user_id');
    }

    public function recipientOffice(): BelongsTo
    {
        return $this->belongsTo(Office::class, 'recipient_office_id');
    }

    public function scopeVisibleTo(Builder $query, User $user): Builder
    {
        return $query->where(function (Builder $q) use ($user) {
            $q->where(function (Builder $inner) use ($user) {
                $inner->where('recipient_scope', 'user')
                    ->where('recipient_user_id', $user->id);
            });

            if ($user->isDirector()) {
                $q->orWhereIn('recipient_scope', [
                    'all_users',
                    'all_staff',
                    'all_office_heads',
                    'office',
                    'office_staff',
                    'director',
                ])->orWhere('sender_id', $user->id);
            } elseif ($user->isOfficeHead()) {
                $q->orWhereIn('recipient_scope', ['all_users', 'all_office_heads'])
                    ->orWhere(function (Builder $inner) use ($user) {
                        $inner->whereIn('recipient_scope', ['office', 'office_staff'])
                            ->where('recipient_office_id', $user->office_id);
                    })
                    ->orWhere('sender_id', $user->id);
            } else {
                $q->orWhereIn('recipient_scope', ['all_users', 'all_staff'])
                    ->orWhere(function (Builder $inner) use ($user) {
                        $inner->whereIn('recipient_scope', ['office', 'office_staff'])
                            ->where('recipient_office_id', $user->office_id);
                    });
            }
        });
    }
}
