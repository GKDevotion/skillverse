<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class GovernanceMeetingMinute extends Model {
    protected $table = 'focus_zone_retention_governance_meeting_minutes';
    protected $fillable = ['user_id', 'meeting_title', 'meeting_date', 'attendees', 'decisions', 'follow_up'];
    protected $casts = [
        'meeting_date' => 'date',
    ];
}
