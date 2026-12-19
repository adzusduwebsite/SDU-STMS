<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PartnerAgreement extends Model
{
    public $timestamps = false;

    protected $fillable = ['partner_id', 'file_name', 'file_reference', 'uploaded_at'];

    protected function casts(): array
    {
        return [
            'uploaded_at' => 'datetime',
        ];
    }

    public function partner(): BelongsTo
    {
        return $this->belongsTo(PartnerInstitution::class, 'partner_id');
    }

    public function url(): string
    {
        if (str_starts_with($this->file_reference, 'http://') || str_starts_with($this->file_reference, 'https://')) {
            return $this->file_reference;
        }

        return asset('storage/'.ltrim($this->file_reference, '/'));
    }
}
