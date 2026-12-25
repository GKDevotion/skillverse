<?php
namespace Modules\DistractionLog\Models;
use Illuminate\Database\Eloquent\Model;
class DistractionLog extends Model {
    protected $table='distraction_logs';
    protected $fillable=['user_id','study_focus_session_id','distraction_category_id','category_name','description','duration_minutes','occurred_at'];
    protected $casts=['occurred_at'=>'datetime'];
}
