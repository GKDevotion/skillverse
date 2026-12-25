<?php
namespace Modules\FocusZoneSessions\Models;
use Illuminate\Database\Eloquent\Model;
class FocusZoneSession extends Model {
    protected $table = 'focus_zone_sessions';
    protected $fillable = ['user_id','focus_zone_id','session_date','prepared_minutes','readiness_rating','notes'];
    protected $casts = ['session_date'=>'date'];
    public function zone() { return $this->belongsTo(\Modules\FocusZones\Models\FocusZone::class, 'focus_zone_id'); }
}
