<?php

namespace Modules\Activity\Models;

use Illuminate\Database\Eloquent\Model;

class UserActivityEvent extends Model
{
    protected $fillable = ['user_id', 'event_type', 'title', 'description', 'target_type', 'target_id', 'metadata'];
    protected $casts = ['metadata' => 'array'];
}
