<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PrivacyRequestEvidenceRecords extends Model
{
    protected $table = 'privacy_request_evidence_records';

    protected $fillable = [
        'user_id', 'title', 'reference_code', 'status', 'due_date', 'notes',
    ];

    protected $casts = [
        'due_date' => 'date',
    ];
}
