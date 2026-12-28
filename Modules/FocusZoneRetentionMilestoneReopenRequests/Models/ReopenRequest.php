<?php

namespace Modules\FocusZoneRetentionMilestoneReopenRequests\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class ReopenRequest extends Model
{
    use SoftDeletes;

    protected $table = 'focus_zone_retention_milestone_reopen_requests';

    protected $fillable = [
        'user_id', 'milestone_id', 'title', 'reopen_reason', 'required_follow_up',
        'priority', 'status', 'decision_note', 'decision_at',
    ];

    protected $casts = ['decision_at' => 'datetime'];
}
