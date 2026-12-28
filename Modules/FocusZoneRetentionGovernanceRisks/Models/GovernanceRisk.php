<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class GovernanceRisk extends Model
{
    use SoftDeletes;

    protected $table = 'focus_zone_retention_governance_risks';

    protected $fillable = [
        'user_id', 'risk_reference', 'title', 'description', 'likelihood',
        'impact', 'risk_level', 'status', 'mitigation_plan', 'review_date',
    ];

    protected $casts = ['review_date' => 'date'];
}
