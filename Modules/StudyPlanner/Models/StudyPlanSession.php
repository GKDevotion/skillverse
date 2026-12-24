<?php

namespace Modules\StudyPlanner\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class StudyPlanSession extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'user_id', 'course_id', 'title', 'description', 'starts_at',
        'duration_minutes', 'status', 'completed_at',
    ];

    protected $casts = ['starts_at' => 'datetime', 'completed_at' => 'datetime'];
}
