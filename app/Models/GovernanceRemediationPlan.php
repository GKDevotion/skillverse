<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GovernanceRemediationPlan extends Model
{
    protected $table = 'focus_zone_retention_governance_remediation_plans';
    protected $fillable = ['user_id', 'finding_reference', 'plan_title', 'action_owner', 'target_date', 'progress_status', 'plan_details'];
    protected $casts = [
        'target_date' => 'date',
    ];
}
