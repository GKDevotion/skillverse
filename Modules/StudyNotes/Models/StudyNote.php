<?php

namespace Modules\StudyNotes\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class StudyNote extends Model
{
    use SoftDeletes;

    protected $table = 'study_notes';

    protected $fillable = [
        'user_id', 'course_id', 'lesson_id', 'title', 'body', 'is_pinned',
    ];

    protected $casts = ['is_pinned' => 'boolean'];
}
