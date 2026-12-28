<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PrivacyRequestSlaBreaches extends Model
{
    protected $table = 'privacy_request_sla_breaches';

    protected $fillable = [
        'user_id', 'title', 'reference_code', 'status', 'due_date', 'notes',
    ];

    protected $casts = [
        'due_date' => 'date',
    ];
}
