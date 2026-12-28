<?php

namespace Modules\FocusZoneRetentionReviewActions\Models;

use Illuminate\Database\Eloquent\Model;

class RetentionReviewAction extends Model
{
    protected $table = 'focus_zone_retention_review_actions';

    protected $fillable = [
        'user_id', 'archive_id', 'review_completion_id', 'action_title',
        'details', 'due_on', 'status', 'completed_at',
    ];

    protected $casts = [
        'due_on' => 'date',
        'completed_at' => 'datetime',
    ];
}
