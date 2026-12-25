<?php
namespace Modules\FocusZonePurchaseOrderInsights\Http\Controllers;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
class FocusZonePurchaseOrderInsightsController extends Controller {
 public function index(Request $r) {
  $q=DB::table('focus_zone_purchase_orders')->where('user_id',$r->user()->id);
  $stats=(clone $q)->selectRaw("COUNT(*) as total_orders, SUM(CASE WHEN status='draft' THEN 1 ELSE 0 END) as draft_orders, SUM(CASE WHEN status='sent' THEN 1 ELSE 0 END) as sent_orders, SUM(CASE WHEN status='acknowledged' THEN 1 ELSE 0 END) as acknowledged_orders, SUM(CASE WHEN status='cancelled' THEN 1 ELSE 0 END) as cancelled_orders")->first();
  $byCurrency=(clone $q)->whereIn('status',['sent','acknowledged'])->select('currency')->selectRaw('COUNT(*) as order_count, SUM(line_total) as order_value')->groupBy('currency')->orderBy('currency')->get();
  $recent=(clone $q)->latest('ordered_on')->limit(10)->get(['order_number','item_name','quantity','currency','line_total','status','ordered_on']);
  return view('focuszonepurchaseorderinsights::index',compact('stats','byCurrency','recent'));
 }
}
