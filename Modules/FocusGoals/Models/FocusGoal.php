<?php

namespace Modules\FocusGoals\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class FocusGoal extends Model
{
    protected $fillable = ['user_id', 'title', 'target_minutes', 'target_date', 'status'];

    protected $casts = ['target_date' => 'date'];

    public function user(): BelongsTo
    {
        return $this->belongsTo(\App\Models\User::class);
    }
}
