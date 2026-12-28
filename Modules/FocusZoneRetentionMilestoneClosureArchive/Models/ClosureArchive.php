<?php

namespace Modules\FocusZoneRetentionMilestoneClosureArchive\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class ClosureArchive extends Model
{
    use SoftDeletes;

    protected $table = 'focus_zone_retention_milestone_closure_archive';

    protected $fillable = [
        'user_id', 'milestone_id', 'archive_reference', 'archive_title',
        'archive_location', 'record_category', 'archived_on', 'review_due_on',
        'retention_status', 'notes',
    ];

    protected $casts = ['archived_on' => 'date', 'review_due_on' => 'date'];
}
