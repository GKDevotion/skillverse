<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GovernanceRecommendation extends Model
{
    protected $table = 'focus_zone_retention_governance_recommendations';
    protected $fillable = ['user_id', 'review_reference', 'recommendation', 'priority', 'owner_name', 'target_date', 'status'];
    protected $casts = [
        'target_date' => 'date',
    ];
}
