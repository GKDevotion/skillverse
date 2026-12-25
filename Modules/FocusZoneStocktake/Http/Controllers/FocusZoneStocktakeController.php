<?php
namespace Modules\FocusZoneStocktake\Http\Controllers;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Modules\FocusZoneInventory\Models\FocusZoneInventoryItem as Item;
use Modules\FocusZoneStocktake\Models\FocusZoneStocktake as Stocktake;
use Modules\FocusZoneStocktake\Models\FocusZoneStocktakeLine as Line;
class FocusZoneStocktakeController extends Controller {
 public function index(Request $r) {
  $stocktakes=Stocktake::where('user_id',$r->user()->id)->withCount('lines')->latest('counted_on')->paginate(15);
  $items=Item::where('user_id',$r->user()->id)->where('is_active',true)->orderBy('item_name')->get(['id','item_name','quantity','unit']);
  return view('focuszonestocktake::index',compact('stocktakes','items'));
 }
 public function store(Request $r) {
  $d=$r->validate(['title'=>'required|string|max:150','counted_on'=>'required|date']);
  $items=Item::where('user_id',$r->user()->id)->where('is_active',true)->get(['id','quantity']);
  if($items->isEmpty()) throw ValidationException::withMessages(['items'=>'Add active inventory items before starting a stocktake.']);
  DB::transaction(function()use($r,$d,$items){
   $s=Stocktake::create(['user_id'=>$r->user()->id,'title'=>$d['title'],'counted_on'=>$d['counted_on'],'status'=>'draft']);
   foreach($items as $item) Line::create(['user_id'=>$r->user()->id,'stocktake_id'=>$s->id,'inventory_item_id'=>$item->id,'system_quantity'=>$item->quantity]);
  });
  return back()->with('success','Stocktake created with a snapshot of your active inventory.');
 }
 public function show(Request $r,Stocktake $stocktake) {
  abort_unless($stocktake->user_id===$r->user()->id,403);
  $lines=$stocktake->lines()->orderBy('id')->get();
  $items=Item::where('user_id',$r->user()->id)->pluck('item_name','id');
  return view('focuszonestocktake::show',compact('stocktake','lines','items'));
 }
 public function updateLine(Request $r,Stocktake $stocktake,Line $line) {
  abort_unless($stocktake->user_id===$r->user()->id && $line->stocktake_id===$stocktake->id && $line->user_id===$r->user()->id,403);
  abort_unless($stocktake->status==='draft',409);
  $d=$r->validate(['counted_quantity'=>'required|integer|min:0|max:4294967295','note'=>'nullable|string|max:1000']);
  $line->update($d); return back()->with('success','Count saved.');
 }
 public function apply(Request $r,Stocktake $stocktake) {
  abort_unless($stocktake->user_id===$r->user()->id,403);
  DB::transaction(function()use($r,$stocktake){
   $s=Stocktake::whereKey($stocktake->id)->where('user_id',$r->user()->id)->lockForUpdate()->firstOrFail();
   if($s->status!=='draft') throw ValidationException::withMessages(['status'=>'Only draft stocktakes can be applied.']);
   $lines=Line::where('stocktake_id',$s->id)->where('user_id',$r->user()->id)->lockForUpdate()->get();
   if($lines->isEmpty() || $lines->contains(fn($l)=>$l->counted_quantity===null)) throw ValidationException::withMessages(['counts'=>'Enter a counted quantity for every line before applying.']);
   foreach($lines as $line){
    $item=Item::whereKey($line->inventory_item_id)->where('user_id',$r->user()->id)->lockForUpdate()->first();
    if(!$item) throw ValidationException::withMessages(['inventory'=>'An inventory item in this stocktake is no longer available.']);
    $item->quantity=$line->counted_quantity; $item->save();
   }
   $s->status='applied';$s->applied_at=now();$s->save();
  },3);
  return redirect()->route('focus-zone-stocktake.show',$stocktake)->with('success','Stocktake applied. Inventory quantities now match the counted quantities.');
 }
}
