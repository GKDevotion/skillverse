<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class GovernanceAnnualPlan extends Model {
    protected $table = 'focus_zone_retention_governance_annual_plans';
    protected $fillable = ['user_id', 'plan_year', 'objective', 'owner_name', 'target_date', 'status'];
    protected $casts = [
        'target_date' => 'date',
    ];
}
