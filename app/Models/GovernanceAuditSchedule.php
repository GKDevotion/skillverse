<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GovernanceAuditSchedule extends Model
{
    protected $table = 'focus_zone_retention_governance_audit_schedules';
    protected $fillable = ['user_id', 'audit_title', 'audit_scope', 'planned_start', 'planned_end', 'lead_auditor', 'status'];
    protected $casts = [
        'planned_start' => 'date',
        'planned_end' => 'date',
    ];
}
