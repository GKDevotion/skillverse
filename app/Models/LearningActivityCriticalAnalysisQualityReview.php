<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class LearningActivityCriticalAnalysisQualityReview extends Model
{
    use SoftDeletes;

    protected $table = 'learning_activity_critical_analysis_quality_reviews';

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
