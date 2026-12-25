<?php
namespace Modules\FocusZonePurchasing\Http\Controllers;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Modules\FocusZoneInventory\Models\FocusZoneInventoryItem as Item;
use Modules\FocusZoneSuppliers\Models\FocusZoneSupplier as Supplier;
use Modules\FocusZonePurchasing\Models\FocusZonePurchaseRequest as Purchase;
class FocusZonePurchaseRequestController extends Controller {
 public function index(Request $r){
  $uid=$r->user()->id;$requests=Purchase::where('user_id',$uid)->latest()->paginate(20);
  $items=Item::where('user_id',$uid)->where('is_active',true)->orderBy('item_name')->get();
  $suppliers=Supplier::where('user_id',$uid)->where('is_active',true)->orderBy('supplier_name')->get();
  return view('focuszonepurchasing::index',compact('requests','items','suppliers'));
 }
 public function store(Request $r){
  $d=$r->validate(['inventory_item_id'=>'nullable|integer','supplier_id'=>'nullable|integer','item_name'=>'required|string|max:150','quantity'=>'required|integer|min:1|max:1000000','unit'=>'required|string|max:30','estimated_unit_cost'=>'nullable|numeric|min:0|max:9999999999.99','currency'=>'required|regex:/^[A-Z]{3}$/','needed_by'=>'nullable|date','notes'=>'nullable|string|max:2000']);
  if(!empty($d['inventory_item_id'])) abort_unless(Item::where('id',$d['inventory_item_id'])->where('user_id',$r->user()->id)->exists(),403);
  if(!empty($d['supplier_id'])) abort_unless(Supplier::where('id',$d['supplier_id'])->where('user_id',$r->user()->id)->exists(),403);
  Purchase::create($d+['user_id'=>$r->user()->id,'status'=>'requested']);return back()->with('success','Purchase request created.');
 }
 public function status(Request $r,Purchase $purchase){
  abort_unless($purchase->user_id===$r->user()->id,403);
  $d=$r->validate(['status'=>'required|in:requested,approved,ordered,received,cancelled']);
  $purchase->update($d);return back()->with('success','Purchase request status updated.');
 }
 public function destroy(Request $r,Purchase $purchase){abort_unless($purchase->user_id===$r->user()->id,403);$purchase->delete();return back();}
}
