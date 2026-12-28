<?php
namespace Modules\FocusZoneRetentionMilestoneEvidence\Models;
use Illuminate\Database\Eloquent\Model;
class RetentionMilestoneEvidence extends Model {
 protected $table='focus_zone_retention_milestone_evidence';
 protected $fillable=['user_id','milestone_id','original_name','stored_path','mime_type','file_size','disk'];
}