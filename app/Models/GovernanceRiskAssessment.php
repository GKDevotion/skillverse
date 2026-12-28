<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GovernanceRiskAssessment extends Model
{
    protected $table = 'focus_zone_retention_governance_risk_assessments';
    protected $fillable = ['user_id', 'risk_reference', 'risk_title', 'likelihood', 'impact', 'mitigation', 'review_date'];
    protected $casts = [
        'review_date' => 'date',
    ];
}
