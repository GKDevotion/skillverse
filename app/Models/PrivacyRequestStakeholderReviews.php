<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PrivacyRequestStakeholderReviews extends Model
{
    protected $table = 'privacy_request_stakeholder_reviews';

    protected $fillable = [
        'user_id', 'title', 'reference_code', 'status', 'due_date', 'notes',
    ];

    protected $casts = [
        'due_date' => 'date',
    ];
}
