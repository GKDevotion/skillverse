<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class GovernanceStakeholder extends Model {
    protected $table = 'focus_zone_retention_governance_stakeholders';
    protected $fillable = ['user_id', 'stakeholder_name', 'role_title', 'department', 'contact_email', 'involvement'];
    protected $casts = [

    ];
}
