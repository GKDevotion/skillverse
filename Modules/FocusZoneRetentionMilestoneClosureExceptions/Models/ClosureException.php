<?php

namespace Modules\FocusZoneRetentionMilestoneClosureExceptions\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class ClosureException extends Model
{
    use SoftDeletes;

    protected $table = 'focus_zone_retention_milestone_closure_exceptions';

    protected $fillable = [
        'user_id', 'milestone_id', 'exception_type', 'title', 'reason',
        'mitigation_plan', 'status', 'review_due_date',
    ];

    protected $casts = ['review_due_date' => 'date'];
}
