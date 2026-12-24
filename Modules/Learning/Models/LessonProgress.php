<?php

namespace Modules\Learning\Models;

use Illuminate\Database\Eloquent\Model;

class LessonProgress extends Model
{
    protected $fillable = ['course_enrolment_id','course_lesson_id','completed_at'];
    protected $casts = ['completed_at' => 'datetime'];
}
