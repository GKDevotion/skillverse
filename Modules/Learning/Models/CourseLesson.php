<?php

namespace Modules\Learning\Models;

use Illuminate\Database\Eloquent\Model;

class CourseLesson extends Model
{
    protected $fillable = ['course_id','content_item_id','title','sort_order','duration_minutes','is_preview'];

    protected $casts = ['is_preview' => 'boolean'];

    public function course() { return $this->belongsTo(Course::class); }
    public function content() { return $this->belongsTo(\Modules\Content\Models\ContentItem::class, 'content_item_id'); }
}
