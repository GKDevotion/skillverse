<?php

namespace Modules\FocusZoneStatementDisputeReopenRequests\Models;

use Illuminate\Database\Eloquent\Model;

class StatementDisputeReopenRequest extends Model
{
    protected $table = 'focus_zone_statement_dispute_reopen_requests';

    protected $fillable = [
        'user_id', 'dispute_id', 'request_reason', 'details', 'status', 'decision_note', 'decided_at',
    ];

    protected $casts = ['decided_at' => 'datetime'];
}
