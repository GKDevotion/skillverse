<?php
namespace Modules\FocusZones\Models;
use Illuminate\Database\Eloquent\Model;
class FocusZone extends Model {
    protected $table = 'focus_zones';
    protected $fillable = ['user_id','name','zone_type','description','is_active'];
    protected $casts = ['is_active'=>'boolean'];
}
