<?php
namespace Modules\FocusZoneInventory\Models;
use Illuminate\Database\Eloquent\Model;
class FocusZoneInventoryItem extends Model {
 protected $table='focus_zone_inventory_items';
 protected $fillable=['user_id','focus_zone_id','item_name','item_type','quantity','unit','reorder_level','storage_location','notes','is_active'];
 protected $casts=['is_active'=>'boolean'];
 public function zone(){return $this->belongsTo(\Modules\FocusZones\Models\FocusZone::class,'focus_zone_id');}
}
