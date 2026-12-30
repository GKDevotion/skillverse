<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class LearningSessionKnowledgeTransferImpactAssessments extends Model
{
    use SoftDeletes;

    protected $table = 'learning_session_knowledge_transfer_impact_assessments';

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
