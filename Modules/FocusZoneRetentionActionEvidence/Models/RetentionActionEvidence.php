<?php

namespace Modules\FocusZoneRetentionActionEvidence\Models;

use Illuminate\Database\Eloquent\Model;

class RetentionActionEvidence extends Model
{
    protected $table = 'focus_zone_retention_action_evidence';

    protected $fillable = [
        'user_id', 'action_id', 'original_name', 'stored_path',
        'mime_type', 'file_size', 'disk',
    ];
}
