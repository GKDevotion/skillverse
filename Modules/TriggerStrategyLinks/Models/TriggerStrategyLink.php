<?php

namespace Modules\TriggerStrategyLinks\Models;

use Illuminate\Database\Eloquent\Model;

class TriggerStrategyLink extends Model
{
    protected $table = 'trigger_strategy_links';

    protected $fillable = [
        'user_id', 'distraction_trigger_id', 'distraction_strategy_id',
        'personal_note', 'is_active',
    ];

    protected $casts = ['is_active' => 'boolean'];
}
