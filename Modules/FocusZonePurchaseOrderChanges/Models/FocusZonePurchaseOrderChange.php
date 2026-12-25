<?php
namespace Modules\FocusZonePurchaseOrderChanges\Models;
use Illuminate\Database\Eloquent\Model;
class FocusZonePurchaseOrderChange extends Model {
 protected $table='focus_zone_purchase_order_changes';
 protected $fillable=['user_id','purchase_order_id','field_name','old_value','new_value','reason','changed_at'];
 protected $casts=['changed_at'=>'datetime'];
}
