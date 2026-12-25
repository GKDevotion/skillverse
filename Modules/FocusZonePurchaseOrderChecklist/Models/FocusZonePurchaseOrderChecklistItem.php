<?php
namespace Modules\FocusZonePurchaseOrderChecklist\Models;
use Illuminate\Database\Eloquent\Model;
class FocusZonePurchaseOrderChecklistItem extends Model {
 protected $table='focus_zone_purchase_order_checklist';
 protected $fillable=['user_id','purchase_order_id','check_key','label','is_completed','completed_at','note'];
 protected $casts=['is_completed'=>'boolean','completed_at'=>'datetime'];
}
