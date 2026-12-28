<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class GovernancePrivacyAssuranceReports extends Model
{
    use SoftDeletes;

    protected $table = 'focus_zone_retention_governance_privacy_assurance_reports';

    protected $fillable = [
        'user_id', 'title', 'reference_code', 'status', 'owner_name',
        'due_date', 'description', 'resolution',
    ];

    protected $casts = ['due_date' => 'date'];
}
