<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;

class TrainingRecord extends Model
{
    use SoftDeletes;

    public const NATURES = ['Internal', 'External'];

    public const SCOPES = ['Local', 'Regional', 'National', 'International'];

    public const RECORD_TYPES = ['Attended', 'Conducted'];

    public const ROLES = ['Participant', 'Facilitator', 'Organizer', 'Speaker', 'Host/Emcee', 'Documenter'];

    protected $fillable = [
        'user_id',
        'category_id',
        'title',
        'venue',
        'start_date',
        'end_date',
        'nature',
        'scope',
        'record_type',
        'description',
    ];

    protected function casts(): array
    {
        return [
            'start_date' => 'date',
            'end_date' => 'date',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function roles(): HasMany
    {
        return $this->hasMany(TrainingRecordRole::class);
    }

    public function tags(): BelongsToMany
    {
        return $this->belongsToMany(Category::class, 'training_record_tags');
    }

    public function certificates(): HasMany
    {
        return $this->hasMany(Certificate::class);
    }

    public function evaluation(): HasOne
    {
        return $this->hasOne(TrainingEvaluation::class);
    }

    public function roleNames(): array
    {
        return $this->roles()->pluck('role')->all();
    }
}
