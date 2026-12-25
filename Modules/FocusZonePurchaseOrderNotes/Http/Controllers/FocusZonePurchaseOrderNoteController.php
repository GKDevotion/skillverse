<?php
namespace Modules\FocusZonePurchaseOrderNotes\Http\Controllers;
use App\Http\Controllers\Controller;use Illuminate\Http\Request;
use Modules\FocusZonePurchaseOrders\Models\FocusZonePurchaseOrder as PO;
use Modules\FocusZonePurchaseOrderNotes\Models\FocusZonePurchaseOrderNote as Note;
class FocusZonePurchaseOrderNoteController extends Controller {
 public function index(Request $r,PO $order){abort_unless($order->user_id===$r->user()->id,403);$notes=Note::where('user_id',$r->user()->id)->where('purchase_order_id',$order->id)->latest('noted_at')->paginate(20);return view('focuszonepurchaseordernotes::index',compact('order','notes'));}
 public function store(Request $r,PO $order){abort_unless($order->user_id===$r->user()->id,403);$d=$r->validate(['note_type'=>'required|in:general,call,email,delivery,issue','note'=>'required|string|max:5000','noted_at'=>'nullable|date']);Note::create(['user_id'=>$r->user()->id,'purchase_order_id'=>$order->id,'note_type'=>$d['note_type'],'note'=>$d['note'],'noted_at'=>$d['noted_at']??now()]);return back()->with('success','Order note saved.');}
 public function destroy(Request $r,PO $order,Note $note){abort_unless($order->user_id===$r->user()->id&&$note->user_id===$r->user()->id&&$note->purchase_order_id===$order->id,403);$note->delete();return back()->with('success','Note deleted.');}
}
