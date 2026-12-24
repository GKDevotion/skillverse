<?php

namespace Modules\Reviews\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CourseReview extends Model
{
    protected $fillable = [
        'user_id', 'course_id', 'rating', 'title', 'review', 'status',
        'is_verified_enrolment', 'moderated_by', 'moderated_at',
    ];

    protected $casts = [
        'is_verified_enrolment' => 'boolean',
        'moderated_at' => 'datetime',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(\App\Models\User::class);
    }
}
