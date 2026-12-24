<?php

namespace Modules\Surveys\Models;

use Illuminate\Database\Eloquent\Model;

class PlatformSurvey extends Model
{
    protected $fillable = ['title', 'description', 'questions', 'is_active', 'starts_at', 'ends_at'];
    protected $casts = ['questions' => 'array', 'is_active' => 'boolean', 'starts_at' => 'datetime', 'ends_at' => 'datetime'];

    public function responses()
    {
        return $this->hasMany(PlatformSurveyResponse::class, 'survey_id');
    }
}
