<?php
namespace Modules\FocusZoneStatementDisputes\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
class StatementDispute extends Model {
 use SoftDeletes;
 protected $table='focus_zone_statement_disputes';
 protected $fillable=['user_id','statement_line_id','case_number','reason','description','priority','status','target_resolution_on'];
 protected $casts=['target_resolution_on'=>'date'];
}
