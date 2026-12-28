<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PrivacyGovernanceDecisions extends Model
{
    protected $table = 'privacy_governance_decisions';

    protected $fillable = [
        'user_id', 'title', 'reference_code', 'status', 'due_date', 'notes',
    ];

    protected $casts = [
        'due_date' => 'date',
    ];
}
