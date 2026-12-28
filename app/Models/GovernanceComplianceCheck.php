<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class GovernanceComplianceCheck extends Model {
    protected $table = 'focus_zone_retention_governance_compliance_checks';
    protected $fillable = ['user_id', 'control_reference', 'check_description', 'check_date', 'result', 'remediation_notes'];
    protected $casts = [
        'check_date' => 'date',
    ];
}
