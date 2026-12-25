<?php
namespace Modules\FocusZoneSupplierInvoiceLines\Http\Controllers;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Modules\FocusZoneSupplierInvoices\Models\SupplierInvoice;
use Modules\FocusZoneSupplierInvoiceLines\Models\SupplierInvoiceLine;

class SupplierInvoiceLineController extends Controller {
    public function index(SupplierInvoice $invoice) {
        abort_unless((int)$invoice->user_id===(int)auth()->id(),404);
        $lines=SupplierInvoiceLine::where('user_id',auth()->id())->where('invoice_id',$invoice->id)->orderBy('sort_order')->orderBy('id')->get();
        return view('focuszonesupplierinvoicelines::index',compact('invoice','lines'));
    }
    public function store(Request $request,SupplierInvoice $invoice) {
        abort_unless((int)$invoice->user_id===(int)auth()->id(),404);
        $data=$request->validate([
            'description'=>['required','string','max:240'],
            'quantity'=>['required','numeric','gt:0','max:999999999'],
            'unit'=>['nullable','string','max:40'],
            'unit_price'=>['required','numeric','gte:0','max:999999999999'],
        ]);
        $data['user_id']=auth()->id();
        $data['invoice_id']=$invoice->id;
        $data['line_total']=round((float)$data['quantity']*(float)$data['unit_price'],2);
        $data['sort_order']=(int)SupplierInvoiceLine::where('user_id',auth()->id())->where('invoice_id',$invoice->id)->max('sort_order')+1;
        SupplierInvoiceLine::create($data);
        return back()->with('success','Invoice line added. Invoice header total has not been changed.');
    }
    public function destroy(SupplierInvoice $invoice,SupplierInvoiceLine $line) {
        abort_unless((int)$invoice->user_id===(int)auth()->id(),404);
        abort_unless((int)$line->user_id===(int)auth()->id() && (int)$line->invoice_id===(int)$invoice->id,404);
        $line->delete();
        return back()->with('success','Invoice line removed. Invoice header total has not been changed.');
    }
}
