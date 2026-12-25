<?php

namespace Modules\FocusZoneDisputeArchive\Models;

use Illuminate\Database\Eloquent\Model;

class StatementDisputeArchive extends Model
{
    protected $table = 'focus_zone_dispute_archives';

    protected $fillable = [
        'user_id', 'dispute_id', 'archive_reason', 'archive_note', 'archived_at', 'restored_at',
    ];

    protected $casts = ['archived_at' => 'datetime', 'restored_at' => 'datetime'];
}
