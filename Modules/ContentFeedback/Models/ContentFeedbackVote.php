<?php

namespace Modules\ContentFeedback\Models;

use Illuminate\Database\Eloquent\Model;

class ContentFeedbackVote extends Model
{
    protected $table = 'content_feedback_votes';

    protected $fillable = ['user_id', 'visitor_hash', 'content_type', 'content_id', 'was_helpful'];

    protected $casts = ['was_helpful' => 'boolean'];
}
