<?php
namespace Modules\FocusZoneDisputeRetentionAssignments\Models;
use Illuminate\Database\Eloquent\Model;
use Modules\FocusZoneDisputeRetentionPolicies\Models\DisputeRetentionPolicy;
class DisputeRetentionAssignment extends Model{
 protected $table='focus_zone_dispute_retention_assignments';
 protected $fillable=['user_id','archive_id','policy_id','assigned_at','assigned_by','notes'];
 protected $casts=['assigned_at'=>'datetime'];
 public function policy(){return $this->belongsTo(DisputeRetentionPolicy::class,'policy_id');}
}
