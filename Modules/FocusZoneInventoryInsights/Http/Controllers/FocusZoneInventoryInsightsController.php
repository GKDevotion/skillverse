<?php
namespace Modules\FocusZoneInventoryInsights\Http\Controllers;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
class FocusZoneInventoryInsightsController extends Controller {
 public function index(Request $r){
  $uid=$r->user()->id;
  $items=DB::table('focus_zone_inventory_items')->where('user_id',$uid);
  $summary=(clone $items)->selectRaw('COUNT(*) as item_count, COALESCE(SUM(quantity),0) as total_units, SUM(CASE WHEN quantity <= reorder_level THEN 1 ELSE 0 END) as low_stock_count')->first();
  $byType=(clone $items)->selectRaw('item_type, COUNT(*) as item_count, SUM(quantity) as total_units')->groupBy('item_type')->orderByDesc('item_count')->get();
  $movements=DB::table('focus_zone_inventory_movements')->where('user_id',$uid)->whereBetween('movement_date',[now()->subDays(29)->toDateString(),now()->toDateString()]);
  $movementSummary=(clone $movements)->selectRaw("SUM(CASE WHEN movement_type='in' THEN quantity ELSE 0 END) as stock_in, SUM(CASE WHEN movement_type='out' THEN quantity ELSE 0 END) as stock_out, COUNT(*) as movement_count")->first();
  $lowStock=(clone $items)->where('is_active',true)->whereColumn('quantity','<=','reorder_level')->orderBy('quantity')->limit(15)->get(['item_name','quantity','unit','reorder_level']);
  return view('focuszoneinventoryinsights::index',compact('summary','byType','movementSummary','lowStock'));
 }
}
