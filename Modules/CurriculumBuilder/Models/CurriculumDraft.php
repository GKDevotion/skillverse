<?php

namespace Modules\CurriculumBuilder\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class CurriculumDraft extends Model
{
    use SoftDeletes;

    protected $fillable = ['instructor_id','title','slug','summary','level','status','admin_feedback','submitted_at','reviewed_at'];
    protected $casts = ['submitted_at'=>'datetime','reviewed_at'=>'datetime'];

    public function sections()
    {
        return $this->hasMany(CurriculumDraftSection::class)->orderBy('sort_order');
    }
}
