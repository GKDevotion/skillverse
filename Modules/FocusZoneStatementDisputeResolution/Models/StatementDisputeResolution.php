<?php
namespace Modules\FocusZoneStatementDisputeResolution\Models;
use Illuminate\Database\Eloquent\Model;
class StatementDisputeResolution extends Model {
 protected $table='focus_zone_statement_dispute_resolutions';
 protected $fillable=['user_id','dispute_id','outcome','resolution_note','resolved_on'];
 protected $casts=['resolved_on'=>'date'];
}
