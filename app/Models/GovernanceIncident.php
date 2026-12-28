<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GovernanceIncident extends Model
{
    protected $table = 'focus_zone_retention_governance_incidents';
    protected $fillable = ['user_id', 'incident_reference', 'incident_title', 'incident_date', 'severity', 'description', 'status'];
    protected $casts = [
        'incident_date' => 'date',
    ];
}
