<?php

namespace Modules\CourseQuestions\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class CourseQuestionAnswer extends Model
{
    use SoftDeletes;

    protected $fillable = ['question_id', 'user_id', 'body', 'is_instructor_answer'];
    protected $casts = ['is_instructor_answer' => 'boolean'];
}
