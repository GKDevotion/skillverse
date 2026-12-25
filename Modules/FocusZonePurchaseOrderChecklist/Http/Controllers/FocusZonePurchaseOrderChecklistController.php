<?php
namespace Modules\FocusZonePurchaseOrderChecklist\Http\Controllers;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Modules\FocusZonePurchaseOrders\Models\FocusZonePurchaseOrder as PO;
use Modules\FocusZonePurchaseOrderChecklist\Models\FocusZonePurchaseOrderChecklistItem as Item;
class FocusZonePurchaseOrderChecklistController extends Controller {
 private array $defaults=[
  'quote'=> 'Selected supplier quote verified','price'=>'Price and currency verified','quantity'=>'Quantity and minimum order checked',
  'supplier'=>'Supplier details confirmed','delivery'=>'Expected delivery date recorded','terms'=>'Order terms reviewed','dispatch'=>'Dispatch / delivery plan confirmed','receipt'=>'Goods inspected on receipt'
 ];
 public function index(Request $r,PO $order){
  abort_unless($order->user_id===$r->user()->id,403);
  foreach($this->defaults as $key=>$label) Item::firstOrCreate(['user_id'=>$r->user()->id,'purchase_order_id'=>$order->id,'check_key'=>$key],['label'=>$label]);
  $items=Item::where('user_id',$r->user()->id)->where('purchase_order_id',$order->id)->orderBy('id')->get();
  return view('focuszonepurchaseorderchecklist::index',compact('order','items'));
 }
 public function update(Request $r,PO $order,Item $item){
  abort_unless($order->user_id===$r->user()->id&&$item->user_id===$r->user()->id&&$item->purchase_order_id===$order->id,403);
  $d=$r->validate(['is_completed'=>'required|boolean','note'=>'nullable|string|max:1000']);
  $item->update(['is_completed'=>(bool)$d['is_completed'],'completed_at'=>$d['is_completed']?now():null,'note'=>$d['note']??null]);
  return back()->with('success','Checklist updated.');
 }
}
