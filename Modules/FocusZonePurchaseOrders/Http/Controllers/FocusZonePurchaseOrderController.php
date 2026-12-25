<?php
namespace Modules\FocusZonePurchaseOrders\Http\Controllers;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Modules\FocusZoneSupplierQuotes\Models\FocusZoneSupplierQuote as Quote;
use Modules\FocusZonePurchaseOrders\Models\FocusZonePurchaseOrder as PurchaseOrder;
use Modules\FocusZoneSuppliers\Models\FocusZoneSupplier as Supplier;
class FocusZonePurchaseOrderController extends Controller {
 public function index(Request $r) {
  $uid=$r->user()->id;
  $orders=PurchaseOrder::where('user_id',$uid)->latest('ordered_on')->paginate(20);
  // Select quotes without an existing order via a user-scoped subquery.
  $quotes=Quote::where('user_id',$uid)->where('status','selected')
   ->whereNotIn('id',PurchaseOrder::where('user_id',$uid)->select('quote_id'))
   ->orderByDesc('decision_at')->get();
  $suppliers=Supplier::where('user_id',$uid)->pluck('supplier_name','id');
  return view('focuszonepurchaseorders::index',compact('orders','quotes','suppliers'));
 }
 public function store(Request $r) {
  $d=$r->validate(['quote_id'=>'required|integer','quantity'=>'required|integer|min:1|max:1000000','expected_on'=>'nullable|date|after_or_equal:today','terms'=>'nullable|string|max:3000']);
  $order=DB::transaction(function()use($r,$d){
   $q=Quote::where('id',$d['quote_id'])->where('user_id',$r->user()->id)->lockForUpdate()->firstOrFail();
   if($q->status!=='selected') throw ValidationException::withMessages(['quote_id'=>'Only a selected quote can be converted into a draft purchase order.']);
   if($q->valid_until && $q->valid_until->isPast()) throw ValidationException::withMessages(['quote_id'=>'This quote has expired. Record a new quote before creating an order.']);
   if($d['quantity'] < $q->minimum_quantity) throw ValidationException::withMessages(['quantity'=>'Quantity is below the supplier minimum quantity.']);
   if(PurchaseOrder::where('user_id',$r->user()->id)->where('quote_id',$q->id)->exists()) throw ValidationException::withMessages(['quote_id'=>'A purchase order already exists for this quote.']);
   $supplier=Supplier::where('id',$q->supplier_id)->where('user_id',$r->user()->id)->firstOrFail();
   $number='SVPO-'.now()->format('ymd').'-'.str_pad((string)($r->user()->id%10000),4,'0',STR_PAD_LEFT).'-'.strtoupper(bin2hex(random_bytes(2)));
   $total=round((float)$q->unit_price*(int)$d['quantity'],2);
   return PurchaseOrder::create([
    'user_id'=>$r->user()->id,'quote_id'=>$q->id,'inventory_item_id'=>$q->inventory_item_id,'supplier_id'=>$supplier->id,
    'order_number'=>$number,'item_name'=>$q->quoted_item_name,'quantity'=>$d['quantity'],'unit'=>'piece',
    'unit_price'=>$q->unit_price,'currency'=>$q->currency,'line_total'=>$total,'ordered_on'=>now()->toDateString(),
    'expected_on'=>$d['expected_on']??null,'status'=>'draft','terms'=>$d['terms']??$q->terms
   ]);
  },3);
  return redirect()->route('focus-zone-purchase-orders.show',$order)->with('success','Draft purchase order created. Review it before marking it sent.');
 }
 public function print(Request $r,PurchaseOrder $order) { abort_unless($order->user_id===$r->user()->id,403); $supplier=Supplier::where('id',$order->supplier_id)->where('user_id',$r->user()->id)->first(); return view('focuszonepurchaseorders::print',compact('order','supplier')); }
 public function show(Request $r,PurchaseOrder $order) {
  abort_unless($order->user_id===$r->user()->id,403);
  $supplier=Supplier::where('id',$order->supplier_id)->where('user_id',$r->user()->id)->first();
  return view('focuszonepurchaseorders::show',compact('order','supplier'));
 }
}
