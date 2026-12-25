<?php

namespace Modules\FocusZoneStatementDisputeReviews\Models;

use Illuminate\Database\Eloquent\Model;

class StatementDisputeReview extends Model
{
    protected $table = 'focus_zone_statement_dispute_reviews';

    protected $fillable = [
        'user_id', 'dispute_id', 'review_score', 'quality_rating', 'review_note', 'reviewed_on',
    ];

    protected $casts = [
        'review_score' => 'integer',
        'reviewed_on' => 'date',
    ];
}
