<?php

namespace Modules\ContentFeedback\Models;

use Illuminate\Database\Eloquent\Model;

class ContentFeedbackComment extends Model
{
    protected $table = 'content_feedback_comments';

    protected $fillable = ['user_id', 'content_type', 'content_id', 'reason', 'comment', 'status'];
}
