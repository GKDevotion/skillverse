<?php

namespace Modules\FocusZoneDisputeRetentionReviews\Models;

use Illuminate\Database\Eloquent\Model;

class DisputeRetentionReview extends Model
{
    protected $table = 'focus_zone_dispute_retention_reviews';

    protected $fillable = [
        'user_id', 'archive_id', 'decision', 'review_reason', 'review_note', 'reviewed_on',
    ];

    protected $casts = ['reviewed_on' => 'date'];
}
