<?php

namespace Modules\Events\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class EventRegistration extends Model
{
    protected $fillable = ['event_id', 'user_id', 'status', 'attended_at'];

    protected $casts = ['attended_at' => 'datetime'];

    public function event(): BelongsTo
    {
        return $this->belongsTo(LearningEvent::class, 'event_id');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(\App\Models\User::class);
    }
}
