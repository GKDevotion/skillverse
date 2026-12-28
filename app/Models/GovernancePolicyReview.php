<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class GovernancePolicyReview extends Model {
    protected $table = 'focus_zone_retention_governance_policy_reviews';
    protected $fillable = ['user_id', 'policy_name', 'version_reference', 'review_date', 'next_review_date', 'review_status', 'comments'];
    protected $casts = [
        'review_date' => 'date',
        'next_review_date' => 'date',
    ];
}
