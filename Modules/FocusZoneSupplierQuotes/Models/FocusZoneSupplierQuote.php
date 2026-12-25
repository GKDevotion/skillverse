<?php
namespace Modules\FocusZoneSupplierQuotes\Models;
use Illuminate\Database\Eloquent\Model;
class FocusZoneSupplierQuote extends Model {
 protected $table='focus_zone_supplier_quotes';
 protected $fillable=['user_id','inventory_item_id','supplier_id','quoted_item_name','unit_price','currency','minimum_quantity','quoted_on','valid_until','reference_number','terms','status','decision_at'];
 protected $casts=['unit_price'=>'decimal:2','minimum_quantity'=>'integer','quoted_on'=>'date','valid_until'=>'date','decision_at'=>'datetime'];
}
