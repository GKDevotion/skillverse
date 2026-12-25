<?php

namespace Modules\FocusPreferences\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class FocusPreference extends Model
{
    protected $fillable = ['user_id', 'focus_minutes', 'short_break_minutes', 'long_break_minutes', 'sessions_before_long_break', 'sound_enabled'];
    protected $casts = ['sound_enabled' => 'boolean'];

    public function user(): BelongsTo
    {
        return $this->belongsTo(\App\Models\User::class);
    }
}
