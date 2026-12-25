<?php
namespace Modules\ZoneMaintenance\Http\Controllers;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Modules\FocusZones\Models\FocusZone;
use Modules\ZoneMaintenance\Models\FocusZoneMaintenanceTask as Task;
use Modules\ZoneMaintenance\Models\FocusZoneMaintenanceLog as Log;
class ZoneMaintenanceController extends Controller {
 public function index(Request $r) {
  $zones=FocusZone::where('user_id',$r->user()->id)->orderBy('name')->get();
  $tasks=Task::where('user_id',$r->user()->id)->with('zone')->orderBy('next_due_on')->latest()->get();
  return view('zonemaintenance::index',compact('zones','tasks'));
 }
 public function store(Request $r) {
  $d=$r->validate(['title'=>'required|string|max:150','focus_zone_id'=>'nullable|integer','maintenance_type'=>'required|in:cleaning,organisation,device,comfort,supplies,other','frequency'=>'required|in:daily,weekly,monthly,quarterly,as_needed','next_due_on'=>'nullable|date']);
  if(!empty($d['focus_zone_id'])) abort_unless(FocusZone::where('id',$d['focus_zone_id'])->where('user_id',$r->user()->id)->exists(),403);
  Task::create($d+['user_id'=>$r->user()->id,'is_active'=>true]); return back()->with('success','Maintenance task created.');
 }
 public function complete(Request $r,Task $task) {
  abort_unless($task->user_id===$r->user()->id,403);
  $d=$r->validate(['completed_on'=>'required|date|before_or_equal:today','duration_minutes'=>'required|integer|min:0|max:1440','notes'=>'nullable|string|max:2000']);
  Log::create($d+['user_id'=>$r->user()->id,'maintenance_task_id'=>$task->id]);
  $date=\Illuminate\Support\Carbon::parse($d['completed_on']);
  $next=match($task->frequency){'daily'=>$date->copy()->addDay(),'weekly'=>$date->copy()->addWeek(),'monthly'=>$date->copy()->addMonth(),'quarterly'=>$date->copy()->addMonths(3),default=>null};
  if($next)$task->update(['next_due_on'=>$next->toDateString()]);
  return back()->with('success','Completion recorded.');
 }
 public function toggle(Request $r,Task $task){abort_unless($task->user_id===$r->user()->id,403);$task->update(['is_active'=>!$task->is_active]);return back();}
 public function destroy(Request $r,Task $task){abort_unless($task->user_id===$r->user()->id,403);DB::transaction(fn()=>Log::where('user_id',$r->user()->id)->where('maintenance_task_id',$task->id)->delete());$task->delete();return back();}
}
