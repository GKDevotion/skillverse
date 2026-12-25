<?php
namespace Modules\FocusZoneInventory\Http\Controllers;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Modules\FocusZones\Models\FocusZone;
use Modules\FocusZoneInventory\Models\FocusZoneInventoryItem as Item;
use Modules\FocusZoneInventory\Models\FocusZoneInventoryMovement as Movement;
class FocusZoneInventoryController extends Controller {
 public function index(Request $r){
  $uid=$r->user()->id;
  $items=Item::where('user_id',$uid)->with('zone')->orderBy('item_name')->paginate(20);
  $zones=FocusZone::where('user_id',$uid)->orderBy('name')->get();
  return view('focuszoneinventory::index',compact('items','zones'));
 }
 public function store(Request $r){
  $d=$r->validate(['item_name'=>'required|string|max:150','focus_zone_id'=>'nullable|integer','item_type'=>'required|in:equipment,supplies,stationery,technology,furniture,other','quantity'=>'required|integer|min:0|max:1000000','unit'=>'required|string|max:30','reorder_level'=>'required|integer|min:0|max:1000000','storage_location'=>'nullable|string|max:120','notes'=>'nullable|string|max:2000']);
  if(!empty($d['focus_zone_id'])) abort_unless(FocusZone::where('id',$d['focus_zone_id'])->where('user_id',$r->user()->id)->exists(),403);
  Item::create($d+['user_id'=>$r->user()->id,'is_active'=>true]);
  return back()->with('success','Inventory item added.');
 }
 public function movement(Request $r,Item $item){
  abort_unless($item->user_id===$r->user()->id,403);
  $d=$r->validate(['movement_type'=>'required|in:in,out','quantity'=>'required|integer|min:1|max:1000000','reason'=>'nullable|string|max:150','movement_date'=>'required|date|before_or_equal:today']);
  DB::transaction(function()use($item,$d,$r){
   $locked=Item::whereKey($item->id)->lockForUpdate()->firstOrFail();
   if($d['movement_type']==='out' && $locked->quantity < $d['quantity']) throw ValidationException::withMessages(['quantity'=>'The quantity cannot exceed the available stock.']);
   $locked->quantity += $d['movement_type']==='in' ? $d['quantity'] : -$d['quantity'];
   $locked->save();
   Movement::create($d+['user_id'=>$r->user()->id,'inventory_item_id'=>$locked->id]);
  });
  return back()->with('success','Stock movement recorded.');
 }
 public function toggle(Request $r,Item $item){abort_unless($item->user_id===$r->user()->id,403);$item->update(['is_active'=>!$item->is_active]);return back();}
 public function destroy(Request $r,Item $item){
  abort_unless($item->user_id===$r->user()->id,403);
  DB::transaction(function()use($item,$r){Movement::where('user_id',$r->user()->id)->where('inventory_item_id',$item->id)->delete();$item->delete();});
  return back()->with('success','Inventory item and movement history deleted.');
 }
}
