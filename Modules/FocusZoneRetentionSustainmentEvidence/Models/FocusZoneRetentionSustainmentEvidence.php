<?php

namespace App\Modules\FocusZoneRetentionSustainmentEvidence\Models;

use Illuminate\Database\Eloquent\Model;

class FocusZoneRetentionSustainmentEvidence extends Model
{
    protected $table = 'focus_zone_retention_sustainment_evidence';

    protected $fillable = [
        'user_id', 'title', 'evidence_type', 'reference',
        'description', 'recorded_on', 'status',
    ];

    protected $casts = ['recorded_on' => 'date'];
}
