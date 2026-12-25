<?php

namespace Modules\DistractionActionPlans\Models;

use Illuminate\Database\Eloquent\Model;

class DistractionActionPlan extends Model
{
    protected $table = 'distraction_action_plans';

    protected $fillable = [
        'user_id', 'title', 'action_description', 'when_to_use',
        'start_date', 'review_date', 'status', 'completion_count',
        'last_completed_at',
    ];

    protected $casts = [
        'start_date' => 'date',
        'review_date' => 'date',
        'last_completed_at' => 'datetime',
    ];
}
