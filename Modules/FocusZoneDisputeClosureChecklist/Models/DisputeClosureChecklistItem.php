<?php

namespace Modules\FocusZoneDisputeClosureChecklist\Models;

use Illuminate\Database\Eloquent\Model;

class DisputeClosureChecklistItem extends Model
{
    protected $table = 'focus_zone_dispute_closure_checklists';

    protected $fillable = [
        'user_id', 'dispute_id', 'item_key', 'item_label', 'is_completed', 'completed_at', 'note',
    ];

    protected $casts = ['is_completed' => 'boolean', 'completed_at' => 'datetime'];
}
