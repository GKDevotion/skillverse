<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class LearningActivityEffectivenessReview extends Model
{
    use SoftDeletes;

    protected $table = 'learning_activity_effectiveness_reviews';

    protected $fillable = [
        'user_id',
        'title',
        'reference_code',
        'status',
        'due_date',
        'notes',
    ];

    protected $casts = [
        'due_date' => 'date',
    ];

    public function scopeOwnedBy($query, int $userId)
    {
        return $query->where('user_id', $userId);
    }
}
