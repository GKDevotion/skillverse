<?php

namespace Modules\FocusEnvironment\Models;

use Illuminate\Database\Eloquent\Model;

class FocusEnvironmentCheck extends Model
{
    protected $table = 'focus_environment_checks';

    protected $fillable = [
        'user_id', 'checked_on', 'items_checked', 'items_total', 'note',
    ];

    protected $casts = ['checked_on' => 'date'];
}
