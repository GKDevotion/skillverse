<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PrivacyRequestGovernanceDashboardRecords extends Model
{
    protected $table = 'privacy_request_governance_dashboard_records';

    protected $fillable = [
        'user_id', 'title', 'reference_code', 'status', 'due_date', 'notes',
    ];

    protected $casts = [
        'due_date' => 'date',
    ];
}
