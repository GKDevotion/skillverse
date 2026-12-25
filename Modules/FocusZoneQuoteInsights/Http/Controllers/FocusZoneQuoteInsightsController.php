<?php
namespace Modules\FocusZoneQuoteInsights\Http\Controllers;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
class FocusZoneQuoteInsightsController extends Controller {
 public function index(Request $r) {
  $q=DB::table('focus_zone_supplier_quotes')->where('user_id',$r->user()->id);
  $stats=(clone $q)->selectRaw("COUNT(*) as total_quotes, SUM(CASE WHEN status='pending' THEN 1 ELSE 0 END) as pending_quotes, SUM(CASE WHEN status='selected' THEN 1 ELSE 0 END) as selected_quotes, SUM(CASE WHEN valid_until IS NOT NULL AND valid_until < ? AND status='pending' THEN 1 ELSE 0 END) as expired_pending", [now()->toDateString()])->first();
  $selected=(clone $q)->where('status','selected')->orderByDesc('decision_at')->limit(15)->get(['inventory_item_id','quoted_item_name','unit_price','currency','minimum_quantity','decision_at']);
  $byCurrency=(clone $q)->where('status','selected')->select('currency')->selectRaw('COUNT(*) as selected_count, AVG(unit_price) as average_unit_price')->groupBy('currency')->orderBy('currency')->get();
  return view('focuszonequoteinsights::index',compact('stats','selected','byCurrency'));
 }
}
