<?php

namespace Modules\Assessment\Models;

use Illuminate\Database\Eloquent\Model;

class QuizAttempt extends Model
{
    protected $fillable = ['quiz_id','user_id','attempt_number','score_points','total_points','percentage','passed','started_at','submitted_at'];
    protected $casts = ['passed' => 'boolean','started_at' => 'datetime','submitted_at' => 'datetime'];

    public function quiz() { return $this->belongsTo(Quiz::class); }
    public function answers() { return $this->hasMany(QuizAttemptAnswer::class); }
}
