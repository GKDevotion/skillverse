<?php
namespace Modules\FocusZoneInventory\Models;
use Illuminate\Database\Eloquent\Model;
class FocusZoneInventoryMovement extends Model {
 protected $table='focus_zone_inventory_movements';
 protected $fillable=['user_id','inventory_item_id','movement_type','quantity','reason','movement_date'];
 protected $casts=['movement_date'=>'date'];
}
