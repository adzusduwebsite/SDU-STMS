<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Category extends Model
{
    public const TYPE_TRAINING = 'training';

    public const TYPE_COMPETENCY = 'competency';

    public const TYPE_KNOWLEDGE = 'knowledge';

    protected $fillable = ['type', 'name', 'is_active'];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
        ];
    }

    public function trainingRecords(): HasMany
    {
        return $this->hasMany(TrainingRecord::class);
    }

    public function assignments(): HasMany
    {
        return $this->hasMany(Assignment::class);
    }

    public function taggedTrainingRecords(): BelongsToMany
    {
        return $this->belongsToMany(TrainingRecord::class, 'training_record_tags');
    }

    public function assignedAssignments(): BelongsToMany
    {
        return $this->belongsToMany(Assignment::class, 'assignment_competencies');
    }

    public function scopeOfType($query, string $type)
    {
        return $query->where('type', $type);
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }
}
