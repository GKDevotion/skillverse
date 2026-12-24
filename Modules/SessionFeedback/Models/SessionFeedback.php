<?php

namespace Modules\SessionFeedback\Models;

use Illuminate\Database\Eloquent\Model;

class SessionFeedback extends Model
{
    protected $table = 'instructor_session_feedback';
    protected $fillable = ['booking_id', 'learner_id', 'instructor_id', 'rating', 'feedback', 'is_public'];
    protected $casts = ['is_public' => 'boolean', 'rating' => 'integer'];
}
