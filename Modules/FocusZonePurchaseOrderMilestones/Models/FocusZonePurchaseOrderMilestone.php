<?php
namespace Modules\FocusZonePurchaseOrderMilestones\Models;use Illuminate\Database\Eloquent\Model;
class FocusZonePurchaseOrderMilestone extends Model {protected $table='focus_zone_purchase_order_milestones';protected $fillable=['user_id','purchase_order_id','milestone_type','title','details','target_date','completed_date','status'];protected $casts=['target_date'=>'date','completed_date'=>'date'];}
