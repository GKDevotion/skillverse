<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class GovernanceDecision extends Model
{
    use SoftDeletes;
    protected $table = 'focus_zone_retention_governance_decisions';
    protected $fillable = ['user_id','decision_reference','subject','context','decision','rationale','decision_status','decided_on','review_on'];
    protected $casts = ['decided_on'=>'date','review_on'=>'date'];
}
