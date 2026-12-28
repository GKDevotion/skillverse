<?php

namespace Modules\FocusZoneRetentionMilestoneClosureApprovals\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class ClosureApproval extends Model
{
    use SoftDeletes;

    protected $table = 'focus_zone_retention_milestone_closure_approvals';

    protected $fillable = [
        'user_id', 'milestone_id', 'request_title', 'closure_summary',
        'requested_reviewer', 'status', 'review_note', 'requested_at', 'reviewed_at',
    ];

    protected $casts = [
        'requested_at' => 'datetime',
        'reviewed_at' => 'datetime',
    ];
}
