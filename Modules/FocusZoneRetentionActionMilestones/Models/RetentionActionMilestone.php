<?php

namespace Modules\FocusZoneRetentionActionMilestones\Models;

use Illuminate\Database\Eloquent\Model;

class RetentionActionMilestone extends Model
{
    protected $table = 'focus_zone_retention_action_milestones';

    protected $fillable = [
        'user_id', 'action_id', 'milestone_title', 'details', 'due_on', 'status', 'completed_at',
    ];

    protected $casts = ['due_on' => 'date', 'completed_at' => 'datetime'];
}
