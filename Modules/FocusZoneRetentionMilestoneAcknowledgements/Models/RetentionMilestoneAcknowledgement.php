<?php

namespace Modules\FocusZoneRetentionMilestoneAcknowledgements\Models;

use Illuminate\Database\Eloquent\Model;

class RetentionMilestoneAcknowledgement extends Model
{
    protected $table = 'focus_zone_retention_milestone_acknowledgements';

    protected $fillable = [
        'user_id', 'milestone_id', 'participant_name', 'participant_role',
        'acknowledgement_type', 'comment', 'acknowledged_on', 'reference_code',
    ];

    protected $casts = ['acknowledged_on' => 'date'];
}
