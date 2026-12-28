<?php

namespace Modules\FocusZoneRetentionActionEscalations\Models;

use Illuminate\Database\Eloquent\Model;

class RetentionActionEscalation extends Model
{
    protected $table = 'focus_zone_retention_action_escalations';

    protected $fillable = [
        'user_id', 'action_id', 'reason', 'details', 'priority', 'status', 'resolved_at',
    ];

    protected $casts = ['resolved_at' => 'datetime'];
}
