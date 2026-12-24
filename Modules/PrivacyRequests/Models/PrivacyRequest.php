<?php

namespace Modules\PrivacyRequests\Models;

use Illuminate\Database\Eloquent\Model;

class PrivacyRequest extends Model
{
    protected $table = 'privacy_requests';

    protected $fillable = ['user_id', 'request_type', 'details', 'status', 'admin_response', 'reviewed_at'];

    protected $casts = ['reviewed_at' => 'datetime'];
}
