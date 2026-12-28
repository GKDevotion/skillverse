<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RetentionSustainmentAction extends Model
{
    protected $table = 'focus_zone_retention_sustainment_actions';

    protected $fillable = [
        'user_id', 'milestone_id', 'action_title', 'owner_label', 'target_date',
        'frequency', 'status', 'success_measure', 'notes',
    ];

    protected $casts = ['target_date' => 'date'];
}
