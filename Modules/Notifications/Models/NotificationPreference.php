<?php

namespace Modules\Notifications\Models;

use Illuminate\Database\Eloquent\Model;

class NotificationPreference extends Model
{
    protected $fillable = ['user_id', 'channel', 'notification_type', 'enabled'];

    protected $casts = ['enabled' => 'boolean'];
}
