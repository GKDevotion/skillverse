<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class LearnerKnowledgeApplicationReviews extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'learner_knowledge_application_reviews';

    protected $fillable = [
        'user_id',
        'title',
        'reference',
        'status',
        'due_date',
        'notes',
    ];

    protected $casts = [
        'due_date' => 'date',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
