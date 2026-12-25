<?php
namespace Modules\FocusZoneStocktakeInsights\Http\Controllers;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
class FocusZoneStocktakeInsightsController extends Controller {
 public function index(Request $r) {
  $uid=$r->user()->id;
  $summary=DB::table('focus_zone_stocktake_lines as l')->join('focus_zone_stocktakes as s',function($j){$j->on('s.id','=','l.stocktake_id')->on('s.user_id','=','l.user_id');})
   ->where('l.user_id',$uid)->where('s.status','applied')
   ->selectRaw('COUNT(*) as counted_lines, SUM(CASE WHEN l.counted_quantity <> l.system_quantity THEN 1 ELSE 0 END) as variance_lines, SUM(CASE WHEN l.counted_quantity > l.system_quantity THEN l.counted_quantity-l.system_quantity ELSE 0 END) as surplus_units, SUM(CASE WHEN l.counted_quantity < l.system_quantity THEN l.system_quantity-l.counted_quantity ELSE 0 END) as shortage_units')->first();
  $recent=DB::table('focus_zone_stocktakes')->where('user_id',$uid)->latest('counted_on')->limit(10)->get(['title','counted_on','status','applied_at']);
  return view('focuszonestocktakeinsights::index',compact('summary','recent'));
 }
}
