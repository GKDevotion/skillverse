<?php
namespace Modules\ZoneMaintenance\Models;
use Illuminate\Database\Eloquent\Model;
class FocusZoneMaintenanceTask extends Model {
 protected $table='focus_zone_maintenance_tasks';
 protected $fillable=['user_id','focus_zone_id','title','maintenance_type','frequency','next_due_on','is_active'];
 protected $casts=['next_due_on'=>'date','is_active'=>'boolean'];
 public function zone(){ return $this->belongsTo(\Modules\FocusZones\Models\FocusZone::class,'focus_zone_id'); }
}
