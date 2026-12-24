<?php

namespace Modules\Assessment\Models;

use Illuminate\Database\Eloquent\Model;

class QuizAttemptAnswer extends Model
{
    protected $fillable = ['quiz_attempt_id','question_id','selected_option_id','is_correct','awarded_points'];
    protected $casts = ['is_correct' => 'boolean'];
}
