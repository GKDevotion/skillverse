<?php
namespace Modules\FocusZonePurchaseOrderNotes\Models;
use Illuminate\Database\Eloquent\Model;
class FocusZonePurchaseOrderNote extends Model {protected $table='focus_zone_purchase_order_notes';protected $fillable=['user_id','purchase_order_id','note_type','note','noted_at'];protected $casts=['noted_at'=>'datetime'];}
