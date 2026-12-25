<?php

namespace Modules\FocusZoneDisputeLegalHolds\Models;

use Illuminate\Database\Eloquent\Model;

class DisputeLegalHold extends Model
{
    protected $table = 'focus_zone_dispute_legal_holds';

    protected $fillable = [
        'user_id', 'archive_id', 'hold_reference', 'hold_reason', 'details',
        'started_on', 'released_on', 'status',
    ];

    protected $casts = ['started_on' => 'date', 'released_on' => 'date'];
}
