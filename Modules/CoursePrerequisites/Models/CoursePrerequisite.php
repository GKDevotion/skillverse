<?php

namespace Modules\CoursePrerequisites\Models;

use Illuminate\Database\Eloquent\Model;

class CoursePrerequisite extends Model
{
    protected $fillable=['course_id','prerequisite_course_id','is_required'];
    protected $casts=['is_required'=>'boolean'];
}
