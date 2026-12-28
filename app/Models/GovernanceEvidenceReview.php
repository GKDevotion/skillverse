<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class GovernanceEvidenceReview extends Model {
    protected $table = 'focus_zone_retention_governance_evidence_reviews';
    protected $fillable = ['user_id', 'evidence_reference', 'reviewer_name', 'review_outcome', 'review_date', 'notes'];
    protected $casts = [
        'review_date' => 'date',
    ];
}
