<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class LearnerContentFeedbackReview extends Model
{
    use SoftDeletes;

    protected $table = 'learner_content_feedback_reviews';

    protected $fillable = [
        'user_id', 'title', 'reference_code', 'status', 'due_date', 'notes',
    ];

    protected $casts = [
        'due_date' => 'date',
    ];
}
