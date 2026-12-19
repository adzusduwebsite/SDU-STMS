<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PartnerContribution extends Model
{
    public const PERIOD_TYPES = ['Yearly', 'Quarterly', 'Semestral'];

    protected $fillable = [
        'partner_id',
        'period_type',
        'period_label',
        'training_count',
        'staff_reached',
        'description',
    ];

    public function partner(): BelongsTo
    {
        return $this->belongsTo(PartnerInstitution::class, 'partner_id');
    }
}
