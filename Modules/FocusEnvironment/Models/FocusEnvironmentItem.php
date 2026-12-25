<?php

namespace Modules\FocusEnvironment\Models;

use Illuminate\Database\Eloquent\Model;

class FocusEnvironmentItem extends Model
{
    protected $table = 'focus_environment_items';

    protected $fillable = [
        'user_id', 'item_name', 'category', 'details',
        'is_required', 'is_active', 'sort_order',
    ];

    protected $casts = [
        'is_required' => 'boolean',
        'is_active' => 'boolean',
    ];
}
