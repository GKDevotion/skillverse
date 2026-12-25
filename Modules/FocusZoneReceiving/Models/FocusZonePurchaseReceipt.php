<?php
namespace Modules\FocusZoneReceiving\Models;
use Illuminate\Database\Eloquent\Model;
class FocusZonePurchaseReceipt extends Model {
 protected $table='focus_zone_purchase_receipts';
 protected $fillable=['user_id','purchase_request_id','inventory_item_id','quantity_received','actual_unit_cost','currency','received_at'];
 protected $casts=['quantity_received'=>'integer','actual_unit_cost'=>'decimal:2','received_at'=>'datetime'];
}
