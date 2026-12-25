<?php
namespace Modules\FocusZonePurchaseOrderTracking\Http\Controllers;
use App\Http\Controllers\Controller;use Illuminate\Http\Request;use Illuminate\Support\Facades\DB;
class FocusZonePurchaseOrderTrackingController extends Controller {
 public function index(Request $r){$uid=$r->user()->id;$o=DB::table('focus_zone_purchase_orders')->where('user_id',$uid);$m=DB::table('focus_zone_purchase_order_milestones')->where('user_id',$uid);
 $summary=(clone $m)->selectRaw("COUNT(*) total,SUM(CASE WHEN status='completed' THEN 1 ELSE 0 END) completed,SUM(CASE WHEN status='pending' AND target_date<CURDATE() THEN 1 ELSE 0 END) overdue")->first();
 $orderSummary=(clone $o)->selectRaw("COUNT(*) total_orders,SUM(CASE WHEN status IN ('sent','acknowledged') THEN 1 ELSE 0 END) active_orders")->first();
 $upcoming=(clone $m)->where('status','pending')->whereNotNull('target_date')->whereDate('target_date','>=',today())->orderBy('target_date')->limit(12)->get();
 $overdue=(clone $m)->where('status','pending')->whereNotNull('target_date')->whereDate('target_date','<',today())->orderBy('target_date')->limit(12)->get();
 $byType=(clone $m)->select('milestone_type')->selectRaw("COUNT(*) total,SUM(CASE WHEN status='completed' THEN 1 ELSE 0 END) completed")->groupBy('milestone_type')->get();
 return view('focuszonepurchaseordertracking::index',compact('summary','orderSummary','upcoming','overdue','byType'));}
}
