<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CourseModuleAppliedCompetencyAssessments extends Model
{
    use HasFactory;

    protected $table = 'course_module_applied_competency_assessments';

    protected $fillable = [
        'user_id', 'title', 'reference_code', 'status', 'review_date', 'notes',
    ];

    protected $casts = ['review_date' => 'date'];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
