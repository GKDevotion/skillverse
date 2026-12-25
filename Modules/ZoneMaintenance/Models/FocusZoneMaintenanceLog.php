<?php
namespace Modules\ZoneMaintenance\Models;
use Illuminate\Database\Eloquent\Model;
class FocusZoneMaintenanceLog extends Model {
 protected $table='focus_zone_maintenance_logs';
 protected $fillable=['user_id','maintenance_task_id','completed_on','duration_minutes','notes'];
 protected $casts=['completed_on'=>'date'];
}
