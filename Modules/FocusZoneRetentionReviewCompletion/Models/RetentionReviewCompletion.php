<?php
namespace Modules\FocusZoneRetentionReviewCompletion\Models;

use Illuminate\Database\Eloquent\Model;

class RetentionReviewCompletion extends Model
{
    protected $table = 'focus_zone_retention_review_completions';

    protected $fillable = [
        'user_id', 'archive_id', 'assignment_id', 'reviewed_on',
        'outcome', 'findings', 'next_review_on',
    ];

    protected $casts = [
        'reviewed_on' => 'date',
        'next_review_on' => 'date',
    ];
}
