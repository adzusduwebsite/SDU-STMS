<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Certificate extends Model
{
    public $timestamps = false;

    protected $fillable = [
        'training_record_id',
        'assignment_assignee_id',
        'file_name',
        'file_reference',
        'file_size',
        'note',
        'uploaded_at',
    ];

    protected function casts(): array
    {
        return [
            'uploaded_at' => 'datetime',
        ];
    }

    public function trainingRecord(): BelongsTo
    {
        return $this->belongsTo(TrainingRecord::class);
    }

    public function assignee(): BelongsTo
    {
        return $this->belongsTo(AssignmentAssignee::class, 'assignment_assignee_id');
    }

    public function url(): string
    {
        if (str_starts_with($this->file_reference, 'http://') || str_starts_with($this->file_reference, 'https://')) {
            return $this->file_reference;
        }

        return asset('storage/'.ltrim($this->file_reference, '/'));
    }
}
