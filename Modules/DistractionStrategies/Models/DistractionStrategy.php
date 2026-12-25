<?php
namespace Modules\DistractionStrategies\Models;
use Illuminate\Database\Eloquent\Model;
class DistractionStrategy extends Model {
    protected $table='distraction_strategies';
    protected $fillable=['user_id','title','description','strategy_type','is_active'];
    protected $casts=['is_active'=>'boolean'];
}
