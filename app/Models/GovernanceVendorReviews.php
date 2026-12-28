<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GovernanceVendorReviews extends Model
{
    protected $table = 'focus_zone_retention_governance_vendor_reviews';

    protected $fillable = [
        'user_id', 'title', 'reference_code', 'status', 'owner_name',
        'due_date', 'description', 'resolution',
    ];

    protected $casts = [
        'due_date' => 'date',
    ];
}
