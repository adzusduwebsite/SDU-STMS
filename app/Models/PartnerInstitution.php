<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class PartnerInstitution extends Model
{
    use SoftDeletes;

    public const TYPES = [
        'Local Government',
        'National Government',
        'Academic Institution',
        'NGO',
        'Humanitarian',
        'Private Sector',
        'Other',
    ];

    protected $fillable = [
        'lead_office_id',
        'created_by',
        'name',
        'type',
        'contact_person',
        'email',
        'phone',
        'expiry_date',
        'signed_by',
    ];

    protected function casts(): array
    {
        return [
            'expiry_date' => 'date',
        ];
    }

    public function leadOffice(): BelongsTo
    {
        return $this->belongsTo(Office::class, 'lead_office_id');
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function agreements(): HasMany
    {
        return $this->hasMany(PartnerAgreement::class, 'partner_id');
    }

    public function contributions(): HasMany
    {
        return $this->hasMany(PartnerContribution::class, 'partner_id');
    }

    public function status(): string
    {
        if (! $this->expiry_date) {
            return 'active';
        }

        $days = now()->startOfDay()->diffInDays($this->expiry_date->copy()->startOfDay(), false);

        if ($days < 0) {
            return 'expired';
        }

        if ($days <= 90) {
            return 'expiring';
        }

        return 'active';
    }
}
