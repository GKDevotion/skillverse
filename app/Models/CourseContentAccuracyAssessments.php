<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CourseContentAccuracyAssessments extends Model
{
    use HasFactory;
    protected $table = 'course_content_accuracy_assessments';
    protected $fillable = ['user_id', 'title', 'reference', 'status', 'due_date', 'notes'];
    protected $casts = ['due_date' => 'date'];
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
