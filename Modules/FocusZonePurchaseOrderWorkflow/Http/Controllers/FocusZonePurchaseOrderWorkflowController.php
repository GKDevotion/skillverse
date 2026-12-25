<?php
namespace Modules\FocusZonePurchaseOrderWorkflow\Http\Controllers;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Modules\FocusZonePurchaseOrders\Models\FocusZonePurchaseOrder as PurchaseOrder;
class FocusZonePurchaseOrderWorkflowController extends Controller {
 public function update(Request $r,PurchaseOrder $order) {
  abort_unless($order->user_id===$r->user()->id,403);
  $d=$r->validate(['status'=>'required|in:sent,acknowledged,cancelled']);
  DB::transaction(function()use($r,$order,$d){
   $o=PurchaseOrder::whereKey($order->id)->where('user_id',$r->user()->id)->lockForUpdate()->firstOrFail();
   $allowed=['draft'=>['sent','cancelled'],'sent'=>['acknowledged','cancelled'],'acknowledged'=>['cancelled']];
   if(!in_array($d['status'],$allowed[$o->status]??[],true)) throw ValidationException::withMessages(['status'=>'That status transition is not allowed.']);
   $o->status=$d['status'];$o->save();
  },3);
  return back()->with('success','Purchase order status updated.');
 }
}
