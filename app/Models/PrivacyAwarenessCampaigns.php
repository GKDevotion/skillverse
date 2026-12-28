<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PrivacyAwarenessCampaigns extends Model
{
    protected $table = 'privacy_awareness_campaigns';

    protected $fillable = ['user_id', 'title', 'reference_code', 'status', 'due_date', 'notes'];

    protected $casts = ['due_date' => 'date'];
}
