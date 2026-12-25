<?php
namespace Modules\FocusZoneStocktake\Models;
use Illuminate\Database\Eloquent\Model;
class FocusZoneStocktakeLine extends Model {
 protected $table='focus_zone_stocktake_lines';
 protected $fillable=['user_id','stocktake_id','inventory_item_id','system_quantity','counted_quantity','note'];
 protected $casts=['system_quantity'=>'integer','counted_quantity'=>'integer'];
}
