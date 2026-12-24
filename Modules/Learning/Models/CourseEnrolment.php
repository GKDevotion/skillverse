<?php

namespace Modules\Learning\Models;

use Illuminate\Database\Eloquent\Model;

class CourseEnrolment extends Model
{
    protected $fillable = ['course_id','user_id','status','enrolled_at','completed_at'];
    protected $casts = ['enrolled_at' => 'datetime', 'completed_at' => 'datetime'];

    public function course() { return $this->belongsTo(Course::class); }
    public function user() { return $this->belongsTo(\App\Models\User::class); }
    public function progress() { return $this->hasMany(LessonProgress::class); }
}
