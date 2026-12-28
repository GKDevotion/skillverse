<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GovernanceReviewCalendar extends Model
{
    protected $table = 'focus_zone_retention_governance_review_calendar';
    protected $fillable = ['user_id', 'review_title', 'review_type', 'scheduled_date', 'review_owner', 'status', 'notes'];
    protected $casts = [
        'scheduled_date' => 'date',
    ];
}
