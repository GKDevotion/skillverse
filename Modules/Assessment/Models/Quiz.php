<?php

namespace Modules\Assessment\Models;

use Illuminate\Database\Eloquent\Model;

class Quiz extends Model
{
    protected $fillable = ['course_id','title','instructions','pass_mark','time_limit_minutes','max_attempts','is_published'];
    protected $casts = ['is_published' => 'boolean'];

    public function course() { return $this->belongsTo(\Modules\Learning\Models\Course::class); }
    public function questions() { return $this->hasMany(QuizQuestion::class)->orderBy('sort_order'); }
    public function attempts() { return $this->hasMany(QuizAttempt::class); }
}
