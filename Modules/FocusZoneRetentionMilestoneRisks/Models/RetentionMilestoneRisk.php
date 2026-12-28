<?php

namespace Modules\FocusZoneRetentionMilestoneRisks\Models;

use Illuminate\Database\Eloquent\Model;

class RetentionMilestoneRisk extends Model
{
    protected $table = 'focus_zone_retention_milestone_risks';

    protected $fillable = [
        'user_id', 'milestone_id', 'risk_title', 'risk_details', 'severity',
        'likelihood', 'status', 'mitigation_plan', 'target_review_on', 'resolved_at',
    ];

    protected $casts = [
        'target_review_on' => 'date',
        'resolved_at' => 'datetime',
    ];
}
