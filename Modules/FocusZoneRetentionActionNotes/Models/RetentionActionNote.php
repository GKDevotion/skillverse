<?php

namespace Modules\FocusZoneRetentionActionNotes\Models;

use Illuminate\Database\Eloquent\Model;

class RetentionActionNote extends Model
{
    protected $table = 'focus_zone_retention_action_notes';

    protected $fillable = ['user_id', 'action_id', 'note', 'note_type'];
}
