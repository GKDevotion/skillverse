<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class GovernanceMilestone extends Model {
    protected $table = 'focus_zone_retention_governance_milestones';
    protected $fillable = ['user_id', 'milestone_name', 'description', 'target_date', 'completed_date', 'status'];
    protected $casts = [
        'target_date' => 'date',
        'completed_date' => 'date',
    ];
}
