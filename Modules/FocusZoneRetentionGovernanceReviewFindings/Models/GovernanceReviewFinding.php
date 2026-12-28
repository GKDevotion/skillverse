<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class GovernanceReviewFinding extends Model
{
    use SoftDeletes;
    protected $table = 'focus_zone_retention_governance_review_findings';
    protected $fillable = ['user_id','finding_reference','finding_title','observation','expected_condition','finding_severity','finding_status','recommended_action','target_date','closed_on'];
    protected $casts = ['target_date'=>'date','closed_on'=>'date'];
}
