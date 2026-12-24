<?php

namespace Modules\Notifications\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SkillVerseNotification extends Model
{
    protected $table = 'skillverse_notifications';

    protected $fillable = ['user_id', 'type', 'title', 'message', 'action_url', 'read_at', 'data'];

    protected $casts = ['read_at' => 'datetime', 'data' => 'array'];

    public function user(): BelongsTo
    {
        return $this->belongsTo(\App\Models\User::class);
    }
}
