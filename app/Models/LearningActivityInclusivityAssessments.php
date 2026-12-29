<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class LearningActivityInclusivityAssessments extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'learning_activity_inclusivity_assessments';

    protected $fillable = [
        'user_id',
        'title',
        'reference_code',
        'status',
        'reviewed_on',
        'due_on',
        'notes',
    ];

    protected $casts = [
        'reviewed_on' => 'date',
        'due_on' => 'date',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
