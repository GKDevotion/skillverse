<?php

namespace Modules\CurriculumBuilder\Models;

use Illuminate\Database\Eloquent\Model;

class CurriculumDraftLesson extends Model
{
    protected $fillable = ['section_id','title','summary','content_type','content','duration_minutes','sort_order'];
}
