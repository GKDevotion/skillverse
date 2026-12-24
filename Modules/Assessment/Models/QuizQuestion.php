<?php

namespace Modules\Assessment\Models;

use Illuminate\Database\Eloquent\Model;

class QuizQuestion extends Model
{
    protected $fillable = ['quiz_id','question_text','question_type','points','sort_order','explanation'];
    public function options() { return $this->hasMany(QuizOption::class)->orderBy('sort_order'); }
}
