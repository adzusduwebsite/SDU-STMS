<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class ActionHistory extends Model
{
    use SoftDeletes;

    public const UPDATED_AT = null;

    protected $table = 'action_history';

    protected $fillable = ['user_id', 'action_type', 'summary'];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
