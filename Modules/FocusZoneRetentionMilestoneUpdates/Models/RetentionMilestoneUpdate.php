<?php

namespace Modules\FocusZoneRetentionMilestoneUpdates\Models;

use Illuminate\Database\Eloquent\Model;

class RetentionMilestoneUpdate extends Model
{
    protected $table = 'focus_zone_retention_milestone_updates';
    protected $fillable = ['user_id', 'milestone_id', 'update_type', 'update_note'];
}
