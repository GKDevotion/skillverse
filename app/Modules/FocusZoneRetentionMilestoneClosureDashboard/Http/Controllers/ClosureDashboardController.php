<?php
namespace App\Modules\FocusZoneRetentionMilestoneClosureDashboard\Http\Controllers;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
class ClosureDashboardController extends Controller {
 public function index(Request $request) {
  $uid=$request->user()->id;
  $tables=['focus_zone_retention_action_milestones','focus_zone_retention_milestone_assignments','focus_zone_retention_milestone_meeting_notes','focus_zone_retention_milestone_evidence','focus_zone_retention_milestone_reviews'];
  $counts=[];
  foreach($tables as $table) $counts[$table]=Schema::hasTable($table)?DB::table($table)->where('user_id',$uid)->count():null;
  $milestones=Schema::hasTable($tables[0])?DB::table($tables[0])->where('user_id',$uid)->orderByDesc('id')->limit(100)->get():collect();
  return view()->file(base_path('Modules/FocusZoneRetentionMilestoneClosureDashboard/Resources/views/index.blade.php'),compact('counts','milestones'));
 }
}
