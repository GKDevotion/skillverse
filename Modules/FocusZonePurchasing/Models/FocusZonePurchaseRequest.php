<?php
namespace Modules\FocusZonePurchasing\Models;
use Illuminate\Database\Eloquent\Model;
class FocusZonePurchaseRequest extends Model {
 protected $table='focus_zone_purchase_requests';
 protected $fillable=['user_id','inventory_item_id','supplier_id','item_name','quantity','unit','estimated_unit_cost','currency','needed_by','status','notes'];
 protected $casts=['needed_by'=>'date','estimated_unit_cost'=>'decimal:2'];
}
