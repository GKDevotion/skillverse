<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class GovernanceException extends Model
{
    use SoftDeletes;

    protected $table = 'focus_zone_retention_governance_exceptions';

    protected $fillable = [
        'user_id', 'reference_code', 'title', 'description', 'severity',
        'status', 'identified_on', 'target_resolution_date',
        'resolution_notes', 'resolved_at',
    ];

    protected $casts = [
        'identified_on' => 'date',
        'target_resolution_date' => 'date',
        'resolved_at' => 'datetime',
    ];
}
