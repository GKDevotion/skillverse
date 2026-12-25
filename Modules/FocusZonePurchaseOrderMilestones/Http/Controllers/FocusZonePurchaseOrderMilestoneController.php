<?php
namespace Modules\FocusZonePurchaseOrderMilestones\Http\Controllers;
use App\Http\Controllers\Controller;use Illuminate\Http\Request;use Modules\FocusZonePurchaseOrders\Models\FocusZonePurchaseOrder as PO;use Modules\FocusZonePurchaseOrderMilestones\Models\FocusZonePurchaseOrderMilestone as M;
class FocusZonePurchaseOrderMilestoneController extends Controller {
 public function index(Request $r,PO $order){abort_unless($order->user_id===$r->user()->id,403);$milestones=M::where('user_id',$r->user()->id)->where('purchase_order_id',$order->id)->orderByRaw("CASE WHEN status='pending' THEN 0 ELSE 1 END")->orderBy('target_date')->get();return view('focuszonepurchaseordermilestones::index',compact('order','milestones'));}
 public function store(Request $r,PO $order){abort_unless($order->user_id===$r->user()->id,403);$d=$r->validate(['milestone_type'=>'required|in:confirmation,production,dispatch,delivery,inspection,update','title'=>'required|string|max:160','details'=>'nullable|string|max:3000','target_date'=>'nullable|date']);M::create(['user_id'=>$r->user()->id,'purchase_order_id'=>$order->id]+$d+['status'=>'pending']);return back()->with('success','Milestone added.');}
 public function complete(Request $r,PO $order,M $milestone){abort_unless($order->user_id===$r->user()->id&&$milestone->user_id===$r->user()->id&&$milestone->purchase_order_id===$order->id,403);$milestone->update(['status'=>'completed','completed_date'=>today()]);return back()->with('success','Milestone completed.');}
 public function destroy(Request $r,PO $order,M $milestone){abort_unless($order->user_id===$r->user()->id&&$milestone->user_id===$r->user()->id&&$milestone->purchase_order_id===$order->id,403);$milestone->delete();return back()->with('success','Milestone deleted.');}
}
