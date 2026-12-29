<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class LearnerStudyHabitAssessments extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'learner_study_habit_assessments';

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
