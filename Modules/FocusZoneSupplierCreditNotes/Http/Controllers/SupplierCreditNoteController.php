<?php
namespace Modules\FocusZoneSupplierCreditNotes\Http\Controllers;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Modules\FocusZoneSupplierInvoices\Models\SupplierInvoice;
use Modules\FocusZoneSupplierCreditNotes\Models\SupplierCreditNote;
class SupplierCreditNoteController extends Controller {
    public function index() {
        $creditNotes=SupplierCreditNote::where('user_id',auth()->id())->latest('credit_date')->paginate(20);
        return view('focuszonesuppliercreditnotes::index',compact('creditNotes'));
    }
    public function create() {
        $invoices=SupplierInvoice::where('user_id',auth()->id())->orderByDesc('invoice_date')->get(['id','invoice_number','supplier_name','currency']);
        return view('focuszonesuppliercreditnotes::create',compact('invoices'));
    }
    public function store(Request $request) {
        $data=$request->validate([
            'invoice_id'=>['nullable','integer'],
            'credit_note_number'=>['required','string','max:100'],
            'supplier_name'=>['required','string','max:160'],
            'credit_date'=>['required','date'],
            'credit_total'=>['required','numeric','gt:0','max:999999999999'],
            'currency'=>['required','string','size:3'],
            'reason'=>['required','in:returned_goods,price_adjustment,damaged_goods,short_delivery,discount,other'],
            'note'=>['nullable','string','max:3000'],
        ]);
        if (!empty($data['invoice_id'])) {
            $invoice=SupplierInvoice::where('user_id',auth()->id())->findOrFail($data['invoice_id']);
            abort_unless(strtoupper($invoice->currency)===strtoupper($data['currency']),422,'Credit note currency must match linked invoice currency.');
        }
        $data['user_id']=auth()->id();
        $data['currency']=strtoupper($data['currency']);
        SupplierCreditNote::create($data);
        return redirect()->route('focus-zone-supplier-credit-notes.index')->with('success','Supplier credit note recorded.');
    }
    public function show(SupplierCreditNote $creditNote) {
        abort_unless((int)$creditNote->user_id===(int)auth()->id(),404);
        return view('focuszonesuppliercreditnotes::show',compact('creditNote'));
    }
    public function update(Request $request,SupplierCreditNote $creditNote) {
        abort_unless((int)$creditNote->user_id===(int)auth()->id(),404);
        $data=$request->validate(['status'=>['required','in:open,accepted,disputed,applied,void'],'note'=>['nullable','string','max:3000']]);
        $creditNote->update($data);
        return back()->with('success','Credit note updated.');
    }
}
