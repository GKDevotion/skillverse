<?php
namespace Modules\FocusZonePurchasingInsights\Http\Controllers;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
class FocusZonePurchasingInsightsController extends Controller {
 public function index(Request $r){
  $q=DB::table('focus_zone_purchase_requests')->where('user_id',$r->user()->id);
  $summary=(clone $q)->selectRaw("COUNT(*) as request_count, SUM(CASE WHEN status='requested' THEN 1 ELSE 0 END) as requested_count, SUM(CASE WHEN status='ordered' THEN 1 ELSE 0 END) as ordered_count, SUM(CASE WHEN status='received' THEN 1 ELSE 0 END) as received_count, COALESCE(SUM(quantity * COALESCE(estimated_unit_cost,0)),0) as estimated_total")->first();
  $statuses=(clone $q)->selectRaw('status, COUNT(*) as total')->groupBy('status')->orderByDesc('total')->get();
  $recent=(clone $q)->orderByDesc('created_at')->limit(10)->get(['item_name','quantity','unit','status','currency','estimated_unit_cost','created_at']);
  return view('focuszonepurchasinginsights::index',compact('summary','statuses','recent'));
 }
}
