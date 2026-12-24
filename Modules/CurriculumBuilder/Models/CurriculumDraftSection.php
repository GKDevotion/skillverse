<?php

namespace Modules\CurriculumBuilder\Models;

use Illuminate\Database\Eloquent\Model;

class CurriculumDraftSection extends Model
{
    protected $fillable = ['curriculum_draft_id','title','sort_order'];
    public function lessons()
    {
        return $this->hasMany(CurriculumDraftLesson::class, 'section_id')->orderBy('sort_order');
    }
}
