<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GovernanceSignoff extends Model
{
    protected $table = 'focus_zone_retention_governance_signoffs';
    protected $fillable = ['user_id', 'review_reference', 'review_period', 'decision', 'signed_by', 'signed_at', 'comments'];
    protected $casts = [
        'signed_at' => 'date',
    ];
}
