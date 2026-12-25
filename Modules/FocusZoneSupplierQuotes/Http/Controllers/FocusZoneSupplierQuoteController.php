<?php
namespace Modules\FocusZoneSupplierQuotes\Http\Controllers;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Modules\FocusZoneInventory\Models\FocusZoneInventoryItem as Item;
use Modules\FocusZoneSuppliers\Models\FocusZoneSupplier as Supplier;
use Modules\FocusZoneSupplierQuotes\Models\FocusZoneSupplierQuote as Quote;
class FocusZoneSupplierQuoteController extends Controller {
 public function index(Request $r) {
  $uid=$r->user()->id;
  $quotes=Quote::where('user_id',$uid)->latest('quoted_on')->paginate(20);
  $items=Item::where('user_id',$uid)->where('is_active',true)->orderBy('item_name')->get(['id','item_name']);
  $suppliers=Supplier::where('user_id',$uid)->where('is_active',true)->orderBy('supplier_name')->get(['id','supplier_name']);
  $names=Supplier::where('user_id',$uid)->pluck('supplier_name','id');
  return view('focuszonesupplierquotes::index',compact('quotes','items','suppliers','names'));
 }
 public function store(Request $r) {
  $d=$r->validate([
   'inventory_item_id'=>'required|integer','supplier_id'=>'required|integer',
   'quoted_item_name'=>'required|string|max:150','unit_price'=>'required|numeric|min:0|max:9999999999.99',
   'currency'=>'required|regex:/^[A-Z]{3}$/','minimum_quantity'=>'required|integer|min:1|max:1000000',
   'quoted_on'=>'required|date','valid_until'=>'nullable|date|after_or_equal:quoted_on',
   'reference_number'=>'nullable|string|max:100','terms'=>'nullable|string|max:3000'
  ]);
  abort_unless(Item::where('id',$d['inventory_item_id'])->where('user_id',$r->user()->id)->exists(),403);
  abort_unless(Supplier::where('id',$d['supplier_id'])->where('user_id',$r->user()->id)->exists(),403);
  Quote::create($d+['user_id'=>$r->user()->id,'status'=>'pending']);
  return back()->with('success','Supplier quote saved.');
 }
 public function update(Request $r,Quote $quote) {
  abort_unless($quote->user_id===$r->user()->id,403);
  if($quote->status!=='pending') abort(409,'Only pending quotes can be edited.');
  $d=$r->validate(['unit_price'=>'required|numeric|min:0|max:9999999999.99','currency'=>'required|regex:/^[A-Z]{3}$/','minimum_quantity'=>'required|integer|min:1|max:1000000','valid_until'=>'nullable|date','reference_number'=>'nullable|string|max:100','terms'=>'nullable|string|max:3000']);
  $quote->update($d);return back()->with('success','Quote updated.');
 }
 public function destroy(Request $r,Quote $quote) {
  abort_unless($quote->user_id===$r->user()->id,403);
  if($quote->status==='selected') abort(409,'A selected quote cannot be deleted. Change its decision first.');
  $quote->delete();return back()->with('success','Quote deleted.');
 }
}
