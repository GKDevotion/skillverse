<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GovernanceIssueEscalation extends Model
{
    protected $table = 'focus_zone_retention_governance_issue_escalations';
    protected $fillable = ['user_id', 'issue_reference', 'issue_summary', 'escalation_level', 'escalated_to', 'escalation_date', 'resolution_status'];
    protected $casts = [
        'escalation_date' => 'date',
    ];
}
