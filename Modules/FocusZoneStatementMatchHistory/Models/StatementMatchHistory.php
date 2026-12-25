<?php
namespace Modules\FocusZoneStatementMatchHistory\Models;
use Illuminate\Database\Eloquent\Model;
class StatementMatchHistory extends Model {
 protected $table='focus_zone_statement_match_history';
 protected $fillable=['user_id','statement_line_id','invoice_id','action','old_status','new_status','note'];
}
