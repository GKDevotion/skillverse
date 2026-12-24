<?php

namespace Modules\Learning\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Course extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'category_id','instructor_id','title','slug','level','status',
        'short_description','description','thumbnail_path','estimated_minutes','published_at',
    ];

    protected $casts = ['published_at' => 'datetime'];

    public function lessons()
    {
        return $this->hasMany(CourseLesson::class)->orderBy('sort_order');
    }

    public function enrolments()
    {
        return $this->hasMany(CourseEnrolment::class);
    }

    public function scopePublished($query)
    {
        return $query->where('status', 'published')->whereNotNull('published_at')->where('published_at', '<=', now());
    }
}
