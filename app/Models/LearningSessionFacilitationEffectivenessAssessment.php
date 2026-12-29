<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class LearningSessionFacilitationEffectivenessAssessment extends Model
{
    use SoftDeletes;

    protected $table = 'learning_session_facilitation_effectiveness_assessments';

    protected $fillable = [
        'user_id',
        'title',
        'reference_code',
        'status',
        'review_date',
        'notes',
    ];

    protected $casts = [
        'review_date' => 'date',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
