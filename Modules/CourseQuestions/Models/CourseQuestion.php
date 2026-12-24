<?php

namespace Modules\CourseQuestions\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class CourseQuestion extends Model
{
    use SoftDeletes;

    protected $fillable = ['course_id', 'user_id', 'title', 'body', 'status'];

    public function answers()
    {
        return $this->hasMany(CourseQuestionAnswer::class, 'question_id')->latest();
    }
}
