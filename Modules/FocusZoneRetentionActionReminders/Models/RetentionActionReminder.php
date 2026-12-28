<?php

namespace Modules\FocusZoneRetentionActionReminders\Models;

use Illuminate\Database\Eloquent\Model;

class RetentionActionReminder extends Model
{
    protected $table = 'focus_zone_retention_action_reminders';

    protected $fillable = [
        'user_id', 'action_id', 'reminder_channel', 'scheduled_for',
        'sent_at', 'status', 'message',
    ];

    public function action()
    {
        return $this->belongsTo(\Modules\FocusZoneRetentionReviewActions\Models\RetentionReviewAction::class, 'action_id');
    }

    protected $casts = [
        'scheduled_for' => 'datetime',
        'sent_at' => 'datetime',
    ];
}
