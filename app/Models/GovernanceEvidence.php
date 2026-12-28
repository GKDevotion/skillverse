<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GovernanceEvidence extends Model
{
    protected $table = 'focus_zone_retention_governance_evidence';
    protected $fillable = ['user_id', 'review_reference', 'evidence_type', 'title', 'description', 'evidence_date', 'status'];
    protected $casts = [
        'evidence_date' => 'date',
    ];
}
