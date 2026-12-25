<?php
namespace Modules\FocusZoneInsights\Http\Controllers;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
class FocusZoneInsightsController extends Controller {
 public function index(Request $request) {
    $userId=$request->user()->id;
    $from=now()->subDays(29)->toDateString(); $to=now()->toDateString();
    $base=DB::table('focus_zone_sessions')->where('user_id',$userId)->whereBetween('session_date',[$from,$to]);
    $summary=(clone $base)->selectRaw('COUNT(*) as log_count, COALESCE(SUM(prepared_minutes),0) as total_minutes, AVG(readiness_rating) as avg_readiness')->first();
    $byZone=(clone $base)->leftJoin('focus_zones','focus_zone_sessions.focus_zone_id','=','focus_zones.id')->selectRaw("COALESCE(focus_zones.name, 'General') as zone_name, COUNT(*) as logs, COALESCE(SUM(prepared_minutes),0) as minutes, AVG(readiness_rating) as readiness")->groupBy('focus_zone_sessions.focus_zone_id','focus_zones.name')->orderByDesc('minutes')->get();
    $daily=(clone $base)->selectRaw('session_date, SUM(prepared_minutes) as minutes, AVG(readiness_rating) as readiness')->groupBy('session_date')->orderBy('session_date')->get();
    return view('focuszoneinsights::index',compact('summary','byZone','daily','from','to'));
 }
}
