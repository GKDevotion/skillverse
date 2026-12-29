<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Relations\BelongsTo;

class CourseInstructionClarityAssessment extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'course_instruction_clarity_assessments';

    protected $fillable = [
        'user_id', 'title', 'reference_code', 'status',
        'review_date', 'due_date', 'notes',
    ];

    protected function casts(): array
    {
        return [
            'review_date' => 'date',
            'due_date' => 'date',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
