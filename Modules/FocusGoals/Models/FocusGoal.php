<?php

namespace Modules\FocusGoals\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class FocusGoal extends Model
{
    protected $fillable = ['user_id', 'title', 'target_minutes', 'target_date', 'status'];
    protected $casts = ['target_date' => 'date'];

    public function user(): BelongsTo
    {
        return $this->belongsTo(\App\Models\User::class);
    }

    public function focusSessions(): HasMany
    {
        return $this->hasMany(\Modules\StudyFocus\Models\StudyFocusSession::class, 'focus_goal_id');
    }
}
