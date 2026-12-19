<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Assignment extends Model
{
    use SoftDeletes;

    public const NATURES = ['Internal', 'External'];

    public const SCOPES = ['Local', 'Regional', 'National', 'International'];

    public const ROLE_OPTIONS = ['Participant', 'Facilitator', 'Organizer', 'Speaker', 'Host/Emcee', 'Documenter'];

    protected $fillable = [
        'assigned_by',
        'category_id',
        'title',
        'description',
        'deadline',
        'nature',
        'scope',
        'venue',
    ];

    protected function casts(): array
    {
        return [
            'deadline' => 'date',
        ];
    }

    public function assigner(): BelongsTo
    {
        return $this->belongsTo(User::class, 'assigned_by');
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function assignees(): HasMany
    {
        return $this->hasMany(AssignmentAssignee::class);
    }

    public function competencies(): BelongsToMany
    {
        return $this->belongsToMany(Category::class, 'assignment_competencies');
    }
}
