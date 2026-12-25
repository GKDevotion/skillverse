<?php

namespace Modules\FocusZoneDisputeArchiveActivity\Models;

use Illuminate\Database\Eloquent\Model;

class DisputeArchiveActivity extends Model
{
    protected $table = 'focus_zone_dispute_archive_activity';

    protected $fillable = [
        'user_id', 'archive_id', 'dispute_id', 'action', 'reason', 'note', 'occurred_at',
    ];

    protected $casts = ['occurred_at' => 'datetime'];
}
