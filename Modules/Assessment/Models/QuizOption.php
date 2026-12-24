<?php

namespace Modules\Assessment\Models;

use Illuminate\Database\Eloquent\Model;

class QuizOption extends Model
{
    protected $fillable = ['question_id','option_text','is_correct','sort_order'];
    protected $casts = ['is_correct' => 'boolean'];
}
