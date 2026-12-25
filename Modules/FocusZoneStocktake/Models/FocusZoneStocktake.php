<?php
namespace Modules\FocusZoneStocktake\Models;
use Illuminate\Database\Eloquent\Model;
class FocusZoneStocktake extends Model {
 protected $table='focus_zone_stocktakes';
 protected $fillable=['user_id','title','counted_on','status','applied_at'];
 protected $casts=['counted_on'=>'date','applied_at'=>'datetime'];
 public function lines(){return $this->hasMany(FocusZoneStocktakeLine::class,'stocktake_id');}
}
