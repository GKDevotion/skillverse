<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class LearningResourceStudySupportReviews extends Model
{
    use HasFactory;

    protected $table = 'learning_resource_study_support_reviews';

    protected $fillable = [
        'user_id', 'title', 'reference_code', 'status', 'review_date', 'notes',
    ];

    protected $casts = ['review_date' => 'date'];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
