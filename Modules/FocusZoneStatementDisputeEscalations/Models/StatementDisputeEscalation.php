<?php
namespace Modules\FocusZoneStatementDisputeEscalations\Models;
use Illuminate\Database\Eloquent\Model;
class StatementDisputeEscalation extends Model {
 protected $table='focus_zone_statement_dispute_escalations';
 protected $fillable=['user_id','dispute_id','escalation_level','trigger_type','note','escalated_at'];
 protected $casts=['escalated_at'=>'datetime'];
}
