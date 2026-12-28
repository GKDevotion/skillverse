<?php
namespace Modules\FocusZoneRetentionMilestonePortfolio\Http\Controllers;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
class FocusZoneRetentionMilestonePortfolioController extends Controller {
 public function index(Request $r) {
  $uid=(int)$r->user()->id;
  $items=DB::table('focus_zone_retention_action_milestones as m')->join('focus_zone_retention_review_actions as a',function($j){$j->on('a.id','=','m.action_id')->on('a.user_id','=','m.user_id');})->where('m.user_id',$uid)->select('m.*','a.action_title')->orderBy('m.due_on')->get();
  $today=now()->toDateString();
  $summary=['total'=>$items->count(),'pending'=>$items->where('status','pending')->count(),'completed'=>$items->where('status','completed')->count(),'overdue'=>$items->filter(fn($x)=>$x->status==='pending' && $x->due_on && $x->due_on<$today)->count(),'no_due_date'=>$items->where('status','pending')->whereNull('due_on')->count()];
  return view('focus-zone-retention-milestone-portfolio::index',compact('items','summary'));
 }
 public function export(Request $r) {
  $uid=(int)$r->user()->id;
  $rows=DB::table('focus_zone_retention_action_milestones as m')->join('focus_zone_retention_review_actions as a',function($j){$j->on('a.id','=','m.action_id')->on('a.user_id','=','m.user_id');})->where('m.user_id',$uid)->select('a.action_title','m.milestone_title','m.due_on','m.status','m.completed_at')->orderBy('m.due_on')->get();
  return response()->streamDownload(function() use($rows){$o=fopen('php://output','w');fputcsv($o,['Action','Milestone','Due date','Status','Completed at']);foreach($rows as $row)fputcsv($o,(array)$row);fclose($o);},'retention-milestone-portfolio.csv',['Content-Type'=>'text/csv; charset=UTF-8']);
 }
}