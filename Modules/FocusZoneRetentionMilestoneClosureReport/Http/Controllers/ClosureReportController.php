<?php
namespace App\Modules\FocusZoneRetentionMilestoneClosureReport\Http\Controllers;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
class ClosureReportController extends Controller {
 public function index(Request $request) {
  $uid=$request->user()->id;
  $tables=['focus_zone_retention_milestone_signoffs','focus_zone_retention_milestone_closure_checklists','focus_zone_retention_milestone_reviews','focus_zone_retention_milestone_evidence'];
  $summary=[]; foreach($tables as $t) $summary[$t]=Schema::hasTable($t)?DB::table($t)->where('user_id',$uid)->count():null;
  $signoffs=Schema::hasTable($tables[0])?DB::table($tables[0])->where('user_id',$uid)->orderByDesc('id')->limit(100)->get():collect();
  $checklist=Schema::hasTable($tables[1])?DB::table($tables[1])->where('user_id',$uid)->selectRaw('milestone_id, COUNT(*) as total, SUM(is_complete) as completed')->groupBy('milestone_id')->get():collect();
  return view('focus_zone_retention_milestone_closure_report::index',compact('summary','signoffs','checklist'));
 }
 public function export(Request $request) {
  abort_unless(Schema::hasTable('focus_zone_retention_milestone_signoffs'),404,'Sign-off module is not installed.');
  $rows=DB::table('focus_zone_retention_milestone_signoffs')->where('user_id',$request->user()->id)->orderBy('milestone_id')->get();
  return response()->streamDownload(function() use($rows) {
   $o=fopen('php://output','w'); fputcsv($o,['Milestone ID','Reviewer','Role','Requested on','Status','Responded on','Response note']);
   foreach($rows as $r) fputcsv($o,[$r->milestone_id,$r->reviewer_name,$r->reviewer_role,$r->requested_on,$r->status,$r->responded_on,$r->response_note]); fclose($o);
  },'milestone-closure-signoffs.csv',['Content-Type'=>'text/csv']);
 }
}
