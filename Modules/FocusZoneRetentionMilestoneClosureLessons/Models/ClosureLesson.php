<?php

namespace Modules\FocusZoneRetentionMilestoneClosureLessons\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class ClosureLesson extends Model
{
    use SoftDeletes;

    protected $table = 'focus_zone_retention_milestone_closure_lessons';

    protected $fillable = [
        'user_id', 'milestone_id', 'lesson_type', 'title', 'lesson_detail',
        'recommended_action', 'impact_level', 'share_with_team',
    ];

    protected $casts = ['share_with_team' => 'boolean'];
}
