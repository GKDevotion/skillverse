<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class GovernanceTrainingRecord extends Model {
    protected $table = 'focus_zone_retention_governance_training_records';
    protected $fillable = ['user_id', 'training_title', 'participant_name', 'completion_date', 'valid_until', 'notes'];
    protected $casts = [
        'completion_date' => 'date',
        'valid_until' => 'date',
    ];
}
