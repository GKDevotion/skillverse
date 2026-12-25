<?php
namespace Modules\FocusZoneCreditNoteApplications\Http\Controllers;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Modules\FocusZoneSupplierInvoices\Models\SupplierInvoice;
use Modules\FocusZoneSupplierCreditNotes\Models\SupplierCreditNote;
use Modules\FocusZoneCreditNoteApplications\Models\CreditNoteApplication;
class CreditNoteApplicationController extends Controller {
    public function index(SupplierCreditNote $creditNote) {
        abort_unless((int)$creditNote->user_id===(int)auth()->id(),404);
        $invoices=SupplierInvoice::where('user_id',auth()->id())->where('currency',$creditNote->currency)->orderByDesc('invoice_date')->get();
        $applications=CreditNoteApplication::where('user_id',auth()->id())->where('credit_note_id',$creditNote->id)->get();
        $appliedTotal=(float)$applications->sum('applied_amount');
        return view('focuszonecreditnoteapplications::index',compact('creditNote','invoices','applications','appliedTotal'));
    }
    public function store(Request $request,SupplierCreditNote $creditNote) {
        abort_unless((int)$creditNote->user_id===(int)auth()->id(),404);
        abort_unless(in_array($creditNote->status,['accepted','open'],true),422,'Only open or accepted credit notes can be applied.');
        $data=$request->validate(['invoice_id'=>['required','integer'],'applied_amount'=>['required','numeric','gt:0','max:999999999999']]);
        $invoice=SupplierInvoice::where('user_id',auth()->id())->findOrFail($data['invoice_id']);
        abort_unless(strtoupper($invoice->currency)===strtoupper($creditNote->currency),422,'Currency must match.');
        DB::transaction(function() use($creditNote,$invoice,$data) {
            $used=(float)CreditNoteApplication::where('user_id',auth()->id())->where('credit_note_id',$creditNote->id)->lockForUpdate()->sum('applied_amount');
            $invoiceUsed=(float)CreditNoteApplication::where('user_id',auth()->id())->where('invoice_id',$invoice->id)->lockForUpdate()->sum('applied_amount');
            if ($used+(float)$data['applied_amount']>(float)$creditNote->credit_total+0.00001) throw ValidationException::withMessages(['applied_amount'=>'Amount exceeds remaining credit note value.']);
            if ($invoiceUsed+(float)$data['applied_amount']>(float)$invoice->invoice_total+0.00001) throw ValidationException::withMessages(['applied_amount'=>'Amount exceeds invoice total.']);
            $existing=CreditNoteApplication::where('user_id',auth()->id())->where('credit_note_id',$creditNote->id)->where('invoice_id',$invoice->id)->first();
            if ($existing) $existing->increment('applied_amount',(float)$data['applied_amount']);
            else CreditNoteApplication::create(['user_id'=>auth()->id(),'credit_note_id'=>$creditNote->id,'invoice_id'=>$invoice->id,'applied_amount'=>$data['applied_amount']]);
        });
        return back()->with('success','Credit note amount applied.');
    }
    public function destroy(SupplierCreditNote $creditNote,CreditNoteApplication $application) {
        abort_unless((int)$creditNote->user_id===(int)auth()->id(),404);
        abort_unless((int)$application->user_id===(int)auth()->id() && (int)$application->credit_note_id===(int)$creditNote->id,404);
        $application->delete();
        return back()->with('success','Credit application removed.');
    }
}
