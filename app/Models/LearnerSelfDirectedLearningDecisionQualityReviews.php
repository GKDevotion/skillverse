<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class LearnerSelfDirectedLearningDecisionQualityReviews extends Model
{
    use SoftDeletes;

    protected $table = 'learner_self_directed_learning_decision_quality_reviews';

    protected $fillable = [
        'user_id', 'title', 'description', 'status',
        'score', 'review_notes', 'reviewed_at',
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
