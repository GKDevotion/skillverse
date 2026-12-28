<?php
namespace Modules\FocusZoneRetentionReviewReminders\Models;

use Illuminate\Database\Eloquent\Model;

class RetentionReviewReminder extends Model
{
    protected $table = 'focus_zone_retention_review_reminders';

    protected $fillable = [
        'user_id', 'archive_id', 'assignment_id', 'reminder_type',
        'due_on', 'recorded_at', 'status', 'note',
    ];

    protected $casts = [
        'due_on' => 'date',
        'recorded_at' => 'datetime',
    ];
}
