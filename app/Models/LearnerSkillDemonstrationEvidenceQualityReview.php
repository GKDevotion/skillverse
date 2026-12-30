<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class LearnerSkillDemonstrationEvidenceQualityReview extends Model
{
    use SoftDeletes;

    protected $table = 'learner_skill_demonstration_evidence_quality_reviews';

    protected $fillable = [
        'user_id', 'title', 'description', 'status', 'score', 'review_notes', 'reviewed_at',
    ];

    protected $casts = [
        'score' => 'integer',
        'reviewed_at' => 'datetime',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
