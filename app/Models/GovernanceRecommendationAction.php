<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class GovernanceRecommendationAction extends Model {
    protected $table = 'focus_zone_retention_governance_recommendation_actions';
    protected $fillable = ['user_id', 'recommendation_reference', 'action_title', 'action_owner', 'due_date', 'status', 'notes'];
    protected $casts = [
        'due_date' => 'date',
    ];
}
