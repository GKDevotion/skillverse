<?php

namespace Modules\DistractionTriggers\Models;

use Illuminate\Database\Eloquent\Model;

class DistractionTrigger extends Model
{
    protected $table = 'distraction_triggers';

    protected $fillable = [
        'user_id', 'trigger_name', 'trigger_type', 'details',
        'occurrences', 'noticed_on', 'is_active',
    ];

    protected $casts = [
        'noticed_on' => 'date',
        'is_active' => 'boolean',
    ];
}
