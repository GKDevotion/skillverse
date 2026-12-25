<?php
namespace Modules\FocusZoneDisputeSlaReminders\Models;
use Illuminate\Database\Eloquent\Model;
class DisputeSlaReminder extends Model {
 protected $table='focus_zone_dispute_sla_reminders';
 protected $fillable=['user_id','dispute_id','reminder_type','due_at','recorded_at','status','note'];
 protected $casts=['due_at'=>'datetime','recorded_at'=>'datetime'];
}
