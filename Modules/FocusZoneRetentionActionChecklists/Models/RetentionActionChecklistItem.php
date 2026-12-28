<?php

namespace Modules\FocusZoneRetentionActionChecklists\Models;

use Illuminate\Database\Eloquent\Model;

class RetentionActionChecklistItem extends Model
{
    protected $table = 'focus_zone_retention_action_checklists';

    protected $fillable = [
        'user_id', 'action_id', 'item_title', 'is_completed', 'completed_at', 'sort_order',
    ];

    protected $casts = ['is_completed' => 'boolean', 'completed_at' => 'datetime'];
}
