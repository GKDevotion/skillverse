<?php

namespace Modules\Privacy\Models;

use Illuminate\Database\Eloquent\Model;

class PrivacyConsentEvent extends Model
{
    protected $table = 'privacy_consent_events';

    protected $fillable = [
        'user_id', 'visitor_token_hash', 'consent_version', 'essential',
        'analytics', 'advertising', 'personalization', 'source',
        'consented_at', 'withdrawn_at',
    ];

    protected $casts = [
        'essential' => 'boolean',
        'analytics' => 'boolean',
        'advertising' => 'boolean',
        'personalization' => 'boolean',
        'consented_at' => 'datetime',
        'withdrawn_at' => 'datetime',
    ];
}
