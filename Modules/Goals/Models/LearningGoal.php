<?php

namespace Modules\Goals\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class LearningGoal extends Model
{
    protected $fillable = ['user_id','title','goal_type','target_value','current_value','period_start','period_end','status'];
    protected $casts = ['period_start'=>'date','period_end'=>'date'];

    public function user(): BelongsTo
    {
        return $this->belongsTo(\App\Models\User::class);
    }

    public function getProgressPercentAttribute(): int
    {
        if ($this->target_value < 1) return 0;
        return min(100, (int) floor(($this->current_value / $this->target_value) * 100));
    }
}
