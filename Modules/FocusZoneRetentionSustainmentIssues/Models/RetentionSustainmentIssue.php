<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RetentionSustainmentIssue extends Model
{
    protected $table = 'focus_zone_retention_sustainment_issues';

    protected $fillable = [
        'user_id', 'milestone_id', 'issue_title', 'severity', 'issue_status',
        'identified_on', 'target_resolution_date', 'impact_description',
        'mitigation_plan', 'resolution_note',
    ];

    protected $casts = [
        'identified_on' => 'date',
        'target_resolution_date' => 'date',
    ];
}
