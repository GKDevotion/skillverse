<?php
namespace Modules\FocusZoneDisputeSlaPolicies\Models;
use Illuminate\Database\Eloquent\Model;
class DisputeSlaPolicy extends Model {
 protected $table='focus_zone_dispute_sla_policies';
 protected $fillable=['user_id','name','priority','response_hours','resolution_hours','is_active'];
 protected $casts=['is_active'=>'boolean'];
}
