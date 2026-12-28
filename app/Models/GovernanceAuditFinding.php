<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GovernanceAuditFinding extends Model
{
    protected $table = 'focus_zone_retention_governance_audit_findings';
    protected $fillable = ['user_id', 'audit_reference', 'finding_title', 'finding_detail', 'severity', 'recommendation', 'target_date'];
    protected $casts = [
        'target_date' => 'date',
    ];
}
