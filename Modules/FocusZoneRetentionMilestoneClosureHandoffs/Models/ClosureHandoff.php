<?php

namespace Modules\FocusZoneRetentionMilestoneClosureHandoffs\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class ClosureHandoff extends Model
{
    use SoftDeletes;

    protected $table = 'focus_zone_retention_milestone_closure_handoffs';

    protected $fillable = [
        'user_id', 'milestone_id', 'handover_title', 'recipient_name',
        'recipient_role', 'handover_scope', 'outstanding_items', 'handover_date',
        'status', 'acknowledgement_note',
    ];

    protected $casts = ['handover_date' => 'date'];
}
