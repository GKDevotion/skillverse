<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PrivacyRequestIdentityVerifications extends Model
{
    protected $table = 'privacy_request_identity_verifications';

    protected $fillable = [
        'user_id', 'title', 'reference_code', 'status', 'due_date', 'notes',
    ];

    protected $casts = [
        'due_date' => 'date',
    ];
}
