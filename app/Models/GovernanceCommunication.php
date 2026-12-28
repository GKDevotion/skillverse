<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class GovernanceCommunication extends Model {
    protected $table = 'focus_zone_retention_governance_communications';
    protected $fillable = ['user_id', 'subject', 'audience', 'channel', 'sent_date', 'message_summary'];
    protected $casts = [
        'sent_date' => 'date',
    ];
}
