<?php
namespace Modules\FocusZonePurchaseOrders\Models;
use Illuminate\Database\Eloquent\Model;
class FocusZonePurchaseOrder extends Model {
 protected $table='focus_zone_purchase_orders';
 protected $fillable=['user_id','quote_id','inventory_item_id','supplier_id','order_number','item_name','quantity','unit','unit_price','currency','line_total','ordered_on','expected_on','status','terms'];
 protected $casts=['quantity'=>'integer','unit_price'=>'decimal:2','line_total'=>'decimal:2','ordered_on'=>'date','expected_on'=>'date'];
}
