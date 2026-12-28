<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GovernanceAssuranceReport extends Model
{
    protected $table = 'focus_zone_retention_governance_assurance_reports';
    protected $fillable = ['user_id', 'report_title', 'reporting_period', 'prepared_by', 'issue_date', 'assurance_rating', 'summary'];
    protected $casts = [
        'issue_date' => 'date',
    ];
}
