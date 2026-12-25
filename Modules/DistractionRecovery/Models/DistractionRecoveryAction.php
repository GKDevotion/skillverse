<?php
namespace Modules\DistractionRecovery\Models;
use Illuminate\Database\Eloquent\Model;
class DistractionRecoveryAction extends Model {
    protected $table='distraction_recovery_actions';
    protected $fillable=['user_id','distraction_log_id','action_taken','return_to_focus_minutes','reflection','recorded_at'];
    protected $casts=['recorded_at'=>'datetime'];
}
