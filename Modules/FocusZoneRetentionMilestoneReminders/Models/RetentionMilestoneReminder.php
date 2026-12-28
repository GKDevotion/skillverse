<?php

namespace Modules\FocusZoneRetentionMilestoneReminders\Models;

use Illuminate\Database\Eloquent\Model;

class RetentionMilestoneReminder extends Model
{
    protected $table = 'focus_zone_retention_milestone_reminders';
    protected $fillable = ['user_id', 'milestone_id', 'remind_at', 'channel', 'status', 'note'];
    protected $casts = ['remind_at' => 'datetime'];
}
