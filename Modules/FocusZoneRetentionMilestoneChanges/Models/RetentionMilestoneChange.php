<?php

namespace Modules\FocusZoneRetentionMilestoneChanges\Models;

use Illuminate\Database\Eloquent\Model;

class RetentionMilestoneChange extends Model
{
    protected $table = 'focus_zone_retention_milestone_changes';

    protected $fillable = [
        'user_id', 'milestone_id', 'field_name', 'old_value',
        'new_value', 'change_reason', 'changed_at',
    ];

    protected $casts = ['changed_at' => 'datetime'];
}
