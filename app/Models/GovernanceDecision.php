<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GovernanceDecision extends Model
{
    protected $table = 'focus_zone_retention_governance_decisions_register';
    protected $fillable = ['user_id', 'decision_reference', 'decision_title', 'decision_date', 'decision_owner', 'decision_detail', 'implementation_status'];
    protected $casts = [
        'decision_date' => 'date',
    ];
}
