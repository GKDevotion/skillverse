<?php
namespace Modules\FocusZoneReceiving\Http\Controllers;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Modules\FocusZonePurchasing\Models\FocusZonePurchaseRequest as Purchase;
use Modules\FocusZoneInventory\Models\FocusZoneInventoryItem as Item;
use Modules\FocusZoneReceiving\Models\FocusZonePurchaseReceipt as Receipt;
class FocusZoneReceivingController extends Controller {
 public function index(Request $r) {
  $requests=Purchase::where('user_id',$r->user()->id)->whereIn('status',['ordered','approved'])->latest()->paginate(20);
  $receipts=Receipt::where('user_id',$r->user()->id)->latest('received_at')->limit(10)->get();
  return view('focuszonereceiving::index',compact('requests','receipts'));
 }
 public function receive(Request $r, Purchase $purchase) {
  abort_unless($purchase->user_id===$r->user()->id,403);
  $data=$r->validate(['actual_unit_cost'=>'nullable|numeric|min:0|max:9999999999.99']);
  DB::transaction(function() use($r,$purchase,$data) {
   $locked=Purchase::whereKey($purchase->id)->where('user_id',$r->user()->id)->lockForUpdate()->firstOrFail();
   if ($locked->status==='received') throw ValidationException::withMessages(['status'=>'This request has already been received.']);
   if (!in_array($locked->status,['ordered','approved'],true)) throw ValidationException::withMessages(['status'=>'Only approved or ordered requests can be received.']);
   if (!$locked->inventory_item_id) throw ValidationException::withMessages(['inventory_item_id'=>'Link this request to an inventory item before receiving stock. Create a linked request from the purchase page.']);
   $item=Item::whereKey($locked->inventory_item_id)->where('user_id',$r->user()->id)->lockForUpdate()->first();
   if (!$item) throw ValidationException::withMessages(['inventory_item_id'=>'The linked inventory item was not found in your account.']);
   $newQuantity=(int)$item->quantity+(int)$locked->quantity;
   if ($newQuantity>4294967295) throw ValidationException::withMessages(['quantity'=>'The resulting stock quantity is too large.']);
   $item->quantity=$newQuantity; $item->save();
   Receipt::create([
    'user_id'=>$r->user()->id,'purchase_request_id'=>$locked->id,'inventory_item_id'=>$item->id,
    'quantity_received'=>$locked->quantity,'actual_unit_cost'=>$data['actual_unit_cost']??null,
    'currency'=>$locked->currency,'received_at'=>now(),
   ]);
   $locked->status='received'; $locked->save();
  },3);
  return back()->with('success','Stock received and inventory quantity updated.');
 }
}
