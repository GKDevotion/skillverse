<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PrivacyNoticeDeliveryLogs extends Model
{
    protected $table = 'privacy_notice_delivery_logs';

    protected $fillable = ['user_id', 'title', 'reference_code', 'status', 'due_date', 'notes'];

    protected $casts = ['due_date' => 'date'];
}
