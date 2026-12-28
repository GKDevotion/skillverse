<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GovernanceKpi extends Model
{
    protected $table = 'focus_zone_retention_governance_kpis';
    protected $fillable = ['user_id', 'kpi_name', 'measurement_unit', 'target_value', 'actual_value', 'measurement_date', 'notes'];
    protected $casts = [
        'target_value' => 'decimal:2',
        'actual_value' => 'decimal:2',
        'measurement_date' => 'date',
    ];
}
