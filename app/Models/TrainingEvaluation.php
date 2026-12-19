<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TrainingEvaluation extends Model
{
    public const RATINGS = [
        4 => 'Excellent',
        3 => 'Very Good',
        2 => 'Good',
        1 => 'Poor',
    ];

    protected $fillable = [
        'training_record_id',
        'recorded_by',
        'participants_responded',
        'feedback_summary',
        'role_feedback',
        'overall_rating',
    ];

    protected function casts(): array
    {
        return [
            'participants_responded' => 'integer',
            'overall_rating' => 'integer',
        ];
    }

    public function trainingRecord(): BelongsTo
    {
        return $this->belongsTo(TrainingRecord::class);
    }

    public function recorder(): BelongsTo
    {
        return $this->belongsTo(User::class, 'recorded_by');
    }

    public function ratingLabel(): ?string
    {
        return $this->overall_rating ? (self::RATINGS[$this->overall_rating] ?? null) : null;
    }
}
