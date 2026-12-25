<?php

namespace Modules\FocusReflections\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class FocusSessionReflection extends Model
{
    protected $fillable = ['user_id', 'study_focus_session_id', 'focus_rating', 'mood', 'reflection'];

    public function user(): BelongsTo
    {
        return $this->belongsTo(\App\Models\User::class);
    }
}
