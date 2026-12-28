<?php
namespace Modules\FocusZoneDisputeRetentionPolicies\Models;
use Illuminate\Database\Eloquent\Model;
class DisputeRetentionPolicy extends Model {
 protected $table='focus_zone_dispute_retention_policies';
 protected $fillable=['user_id','name','category','retention_days','review_interval_days','is_active','notes'];
 protected $casts=['retention_days'=>'integer','review_interval_days'=>'integer','is_active'=>'boolean'];
}
