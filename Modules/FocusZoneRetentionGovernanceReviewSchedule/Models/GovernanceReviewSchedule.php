<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class GovernanceReviewSchedule extends Model
{
    use SoftDeletes;
    protected $table = 'focus_zone_retention_governance_review_schedules';
    protected $fillable = ['user_id','review_reference','review_title','review_scope','objectives','planned_start','planned_end','review_status','review_notes'];
    protected $casts = ['planned_start'=>'date','planned_end'=>'date'];
}
