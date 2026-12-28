<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RetentionClosureCommunication extends Model
{
    protected $table = 'focus_zone_retention_closure_communications';

    protected $fillable = [
        'user_id', 'milestone_id', 'subject', 'audience', 'channel',
        'communication_date', 'status', 'summary', 'follow_up_note',
    ];

    protected $casts = ['communication_date' => 'date'];
}
