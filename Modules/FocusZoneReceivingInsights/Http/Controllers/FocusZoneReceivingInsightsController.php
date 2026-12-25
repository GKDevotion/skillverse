<?php
namespace Modules\FocusZoneReceivingInsights\Http\Controllers;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
class FocusZoneReceivingInsightsController extends Controller {
 public function index(Request $r) {
  $uid=$r->user()->id;
  $stats=DB::table('focus_zone_purchase_receipts')->where('user_id',$uid)
   ->selectRaw('COUNT(*) as receipt_count, COALESCE(SUM(quantity_received),0) as units_received, COALESCE(SUM(quantity_received * COALESCE(actual_unit_cost,0)),0) as recorded_value')->first();
  $monthly=DB::table('focus_zone_purchase_receipts')->where('user_id',$uid)->where('received_at','>=',now()->subMonths(5)->startOfMonth())
   ->selectRaw("DATE_FORMAT(received_at,'%Y-%m') as month, COUNT(*) as receipts, SUM(quantity_received) as units")
   ->groupBy('month')->orderBy('month')->get();
  $pending=DB::table('focus_zone_purchase_requests')->where('user_id',$uid)->whereIn('status',['requested','approved','ordered'])->count();
  $latest=DB::table('focus_zone_purchase_receipts as r')->join('focus_zone_purchase_requests as p',function($j){$j->on('p.id','=','r.purchase_request_id')->on('p.user_id','=','r.user_id');})
   ->where('r.user_id',$uid)->orderByDesc('r.received_at')->limit(10)
   ->get(['p.item_name','r.quantity_received','r.actual_unit_cost','r.currency','r.received_at']);
  return view('focuszonereceivinginsights::index',compact('stats','monthly','pending','latest'));
 }
}
