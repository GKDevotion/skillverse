<?php
namespace Modules\FocusZonePurchaseOrderChanges\Http\Controllers;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Modules\FocusZonePurchaseOrders\Models\FocusZonePurchaseOrder as PO;
use Modules\FocusZonePurchaseOrderChanges\Models\FocusZonePurchaseOrderChange as Change;
class FocusZonePurchaseOrderChangeController extends Controller {
 public function index(Request $r, PO $order) {
  abort_unless($order->user_id===$r->user()->id,403);
  $changes=Change::where('user_id',$r->user()->id)->where('purchase_order_id',$order->id)->latest('changed_at')->paginate(20);
  return view('focuszonepurchaseorderchanges::index',compact('order','changes'));
 }
 public function store(Request $r, PO $order) {
  abort_unless($order->user_id===$r->user()->id,403);
  $d=$r->validate(['field_name'=>'required|in:quantity,unit_price,expected_on,terms','new_value'=>'nullable|string|max:3000','reason'=>'nullable|string|max:1000']);
  DB::transaction(function() use($r,$order,$d) {
   $o=PO::whereKey($order->id)->where('user_id',$r->user()->id)->lockForUpdate()->firstOrFail();
   if (!in_array($o->status,['draft','sent'],true)) throw ValidationException::withMessages(['field_name'=>'Only draft or sent orders can be amended through this screen.']);
   $field=$d['field_name']; $old=(string)($o->{$field} ?? '');
   $new=$d['new_value'] ?? '';
   if ($field==='quantity') { if (!ctype_digit($new) || (int)$new<1 || (int)$new>1000000) throw ValidationException::withMessages(['new_value'=>'Enter a quantity between 1 and 1,000,000.']); $new=(string)(int)$new; }
   if ($field==='unit_price') { if (!is_numeric($new) || (float)$new<0 || (float)$new>9999999999) throw ValidationException::withMessages(['new_value'=>'Enter a valid non-negative unit price.']); $new=number_format((float)$new,2,'.',''); }
   if ($field==='expected_on' && $new!=='' && !strtotime($new)) throw ValidationException::withMessages(['new_value'=>'Enter a valid expected date.']);
   if ($field==='terms' && strlen($new)>3000) throw ValidationException::withMessages(['new_value'=>'Terms are too long.']);
   $o->{$field}=$new===''?null:$new;
   if (in_array($field,['quantity','unit_price'],true)) $o->line_total=round((float)$o->quantity*(float)$o->unit_price,2);
   $o->save();
   Change::create(['user_id'=>$r->user()->id,'purchase_order_id'=>$o->id,'field_name'=>$field,'old_value'=>$old,'new_value'=>$new,'reason'=>$d['reason']??null,'changed_at'=>now()]);
  },3);
  return back()->with('success','Order amended and change recorded.');
 }
}
