<?php

namespace Modules\Surveys\Models;

use Illuminate\Database\Eloquent\Model;

class PlatformSurveyResponse extends Model
{
    protected $fillable = ['survey_id', 'user_id', 'guest_token', 'answers'];
    protected $casts = ['answers' => 'array'];
}
