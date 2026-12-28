<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PrivacyNoticeRegisters extends Model
{
    protected $table = 'privacy_notice_registers';

    protected $fillable = [
        'user_id', 'title', 'reference_code', 'status', 'due_date', 'notes',
    ];

    protected $casts = [
        'due_date' => 'date',
    ];
}
