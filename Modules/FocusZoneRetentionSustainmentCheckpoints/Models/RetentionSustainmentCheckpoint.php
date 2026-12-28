<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RetentionSustainmentCheckpoint extends Model
{
    protected $table = 'focus_zone_retention_sustainment_checkpoints';

    protected $fillable = [
        'user_id', 'milestone_id', 'checkpoint_title', 'scheduled_for',
        'completed_on', 'checkpoint_type', 'status', 'observation', 'next_step',
    ];

    protected $casts = ['scheduled_for' => 'date', 'completed_on' => 'date'];
}
