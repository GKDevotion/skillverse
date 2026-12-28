<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PrivacyConsentWithdrawals extends Model
{
    protected $table = 'privacy_consent_withdrawals';

    protected $fillable = ['user_id', 'title', 'reference_code', 'status', 'due_date', 'notes'];

    protected $casts = ['due_date' => 'date'];
}
