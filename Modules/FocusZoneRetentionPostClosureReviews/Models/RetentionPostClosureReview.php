<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RetentionPostClosureReview extends Model
{
    protected $table = 'focus_zone_retention_post_closure_reviews';

    protected $fillable = [
        'user_id', 'milestone_id', 'review_title', 'review_date', 'review_type',
        'effectiveness_score', 'review_status', 'findings', 'recommended_action',
    ];

    protected $casts = [
        'review_date' => 'date',
        'effectiveness_score' => 'integer',
    ];
}
