<?php
namespace Modules\ZoneMaintenanceInsights\Http\Controllers;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
class ZoneMaintenanceInsightsController extends Controller {
 public function index(Request $r) {
  $uid=$r->user()->id;$from=now()->subDays(29)->toDateString();$to=now()->toDateString();
  $base=DB::table('focus_zone_maintenance_logs')->where('user_id',$uid)->whereBetween('completed_on',[$from,$to]);
  $summary=(clone $base)->selectRaw('COUNT(*) as completed_tasks, COALESCE(SUM(duration_minutes),0) as total_minutes, COUNT(DISTINCT completed_on) as active_days')->first();
  $types=(clone $base)->join('focus_zone_maintenance_tasks','focus_zone_maintenance_logs.maintenance_task_id','=','focus_zone_maintenance_tasks.id')->selectRaw('focus_zone_maintenance_tasks.maintenance_type, COUNT(*) as completions, SUM(focus_zone_maintenance_logs.duration_minutes) as minutes')->groupBy('focus_zone_maintenance_tasks.maintenance_type')->orderByDesc('completions')->get();
  $daily=(clone $base)->selectRaw('completed_on, COUNT(*) as completions, SUM(duration_minutes) as minutes')->groupBy('completed_on')->orderBy('completed_on')->get();
  return view('zonemaintenanceinsights::index',compact('summary','types','daily','from','to'));
 }
}
