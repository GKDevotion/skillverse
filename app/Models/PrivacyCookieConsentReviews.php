<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PrivacyCookieConsentReviews extends Model
{
    protected $table = 'privacy_cookie_consent_reviews';

    protected $fillable = [
        'user_id', 'title', 'reference_code', 'status', 'due_date', 'notes',
    ];

    protected $casts = [
        'due_date' => 'date',
    ];
}
