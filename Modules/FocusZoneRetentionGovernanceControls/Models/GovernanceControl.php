<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class GovernanceControl extends Model
{
    use SoftDeletes;
    protected $table = 'focus_zone_retention_governance_controls';
    protected $fillable = ['user_id','control_reference','control_name','control_description','control_type','implementation_status','effectiveness','last_tested_on','next_test_due','evidence_notes'];
    protected $casts = ['last_tested_on'=>'date','next_test_due'=>'date'];
}
