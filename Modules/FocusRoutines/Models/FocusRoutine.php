<?php

namespace Modules\FocusRoutines\Models;

use Illuminate\Database\Eloquent\Model;

class FocusRoutine extends Model
{
    protected $table = 'focus_routines';

    protected $fillable = [
        'user_id', 'name', 'purpose', 'duration_minutes', 'steps',
        'is_active', 'times_completed', 'last_completed_at',
    ];

    protected $casts = [
        'steps' => 'array',
        'is_active' => 'boolean',
        'last_completed_at' => 'datetime',
    ];
}
