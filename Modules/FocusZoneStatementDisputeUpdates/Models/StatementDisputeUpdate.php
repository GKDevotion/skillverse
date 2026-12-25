<?php
namespace Modules\FocusZoneStatementDisputeUpdates\Models;
use Illuminate\Database\Eloquent\Model;
class StatementDisputeUpdate extends Model {
 protected $table='focus_zone_statement_dispute_updates';
 protected $fillable=['user_id','dispute_id','update_type','message','occurred_at'];
 protected $casts=['occurred_at'=>'datetime'];
}
