<?php

namespace Modules\StudyFocus\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class StudyFocusSession extends Model
{
    protected $table = 'study_focus_sessions';

    protected $fillable = [
        'user_id', 'focus_goal_id', 'label', 'planned_minutes', 'completed_minutes',
        'status', 'started_at', 'ended_at',
    ];

    protected $casts = [
        'started_at' => 'datetime',
        'ended_at' => 'datetime',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(\App\Models\User::class);
    }

    public function focusGoal(): BelongsTo
    {
        return $this->belongsTo(\Modules\FocusGoals\Models\FocusGoal::class, 'focus_goal_id');
    }
}
