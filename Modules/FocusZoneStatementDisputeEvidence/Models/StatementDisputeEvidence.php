<?php
namespace Modules\FocusZoneStatementDisputeEvidence\Models;
use Illuminate\Database\Eloquent\Model;
class StatementDisputeEvidence extends Model {
 protected $table='focus_zone_statement_dispute_evidence';
 protected $fillable=['user_id','dispute_id','original_name','stored_path','mime_type','file_size'];
}
