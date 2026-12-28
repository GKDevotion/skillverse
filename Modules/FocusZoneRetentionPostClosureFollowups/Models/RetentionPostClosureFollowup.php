<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RetentionPostClosureFollowup extends Model
{
    protected $table = 'focus_zone_retention_post_closure_followups';

    protected $fillable = [
        'user_id', 'milestone_id', 'title', 'purpose', 'due_date',
        'completed_at', 'priority', 'status', 'outcome_note',
    ];

    protected $casts = ['due_date' => 'date', 'completed_at' => 'date'];
}
