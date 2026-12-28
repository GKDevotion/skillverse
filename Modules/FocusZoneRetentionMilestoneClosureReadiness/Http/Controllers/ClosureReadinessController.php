<?php
namespace App\Modules\FocusZoneRetentionMilestoneClosureReadiness\Http\Controllers;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
class ClosureReadinessController extends Controller {
 public function index(Request $request) {
  $uid=$request->user()->id;
  $milestones=Schema::hasTable('focus_zone_retention_action_milestones')?DB::table('focus_zone_retention_action_milestones')->where('user_id',$uid)->orderByDesc('id')->limit(150)->get():collect();
  $blockers=Schema::hasTable('focus_zone_retention_milestone_closure_blockers')?DB::table('focus_zone_retention_milestone_closure_blockers')->where('user_id',$uid)->get()->groupBy('milestone_id'):collect();
  $checklists=Schema::hasTable('focus_zone_retention_milestone_closure_checklists')?DB::table('focus_zone_retention_milestone_closure_checklists')->where('user_id',$uid)->get()->groupBy('milestone_id'):collect();
  $handovers=Schema::hasTable('focus_zone_retention_milestone_handovers')?DB::table('focus_zone_retention_milestone_handovers')->where('user_id',$uid)->get()->groupBy('milestone_id'):collect();
  return view('focus_zone_retention_milestone_closure_readiness::index',compact('milestones','blockers','checklists','handovers'));
 }
}
