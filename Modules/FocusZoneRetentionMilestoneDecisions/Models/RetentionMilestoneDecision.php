<?php

namespace Modules\FocusZoneRetentionMilestoneDecisions\Models;

use Illuminate\Database\Eloquent\Model;

class RetentionMilestoneDecision extends Model
{
    protected $table = 'focus_zone_retention_milestone_decisions';

    protected $fillable = [
        'user_id', 'milestone_id', 'decision_title', 'decision_type',
        'decision_details', 'rationale', 'decided_on', 'status',
    ];

    protected $casts = ['decided_on' => 'date'];
}
