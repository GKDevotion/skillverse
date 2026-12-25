<?php
namespace Modules\FocusZoneStatementFollowUps\Models;
use Illuminate\Database\Eloquent\Model;
class StatementFollowUp extends Model {
 protected $table='focus_zone_statement_follow_ups';
 protected $fillable=['user_id','statement_line_id','action_type','subject','details','due_on','status','completed_at'];
 protected $casts=['due_on'=>'date','completed_at'=>'datetime'];
}
