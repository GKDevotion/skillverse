<?php
namespace Modules\FocusZoneSupplierStatementReconciliation\Http\Controllers;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Modules\FocusZoneSupplierInvoices\Models\SupplierInvoice;
use Modules\FocusZoneSupplierStatementReconciliation\Models\SupplierStatementLine;
class SupplierStatementController extends Controller {
 public function index() {
  $lines=SupplierStatementLine::where('user_id',auth()->id())->latest('statement_date')->paginate(25);
  $invoices=SupplierInvoice::where('user_id',auth()->id())->orderByDesc('invoice_date')->get(['id','invoice_number','supplier_name']);
  return view('focuszonesupplierstatementreconciliation::index',compact('lines','invoices'));
 }
 public function store(Request $request) {
  $data=$request->validate([
   'supplier_name'=>['required','string','max:160'],'reference_number'=>['nullable','string','max:100'],
   'statement_date'=>['required','date'],'entry_type'=>['required','in:invoice,payment,credit,adjustment'],
   'debit_amount'=>['required','numeric','min:0','max:999999999999'],
   'credit_amount'=>['required','numeric','min:0','max:999999999999'],
   'currency'=>['required','string','size:3'],'description'=>['nullable','string','max:500'],
   'invoice_id'=>['nullable','integer'],
  ]);
  if ((float)$data['debit_amount']>0 && (float)$data['credit_amount']>0) return back()->withErrors(['debit_amount'=>'Enter a debit or a credit, not both.'])->withInput();
  if ((float)$data['debit_amount']===(float)$data['credit_amount']) return back()->withErrors(['debit_amount'=>'Enter a non-zero debit or credit amount.'])->withInput();
  if (!empty($data['invoice_id'])) SupplierInvoice::where('user_id',auth()->id())->findOrFail($data['invoice_id']);
  $data['user_id']=auth()->id(); $data['currency']=strtoupper($data['currency']);
  SupplierStatementLine::create($data);
  return back()->with('success','Statement entry recorded.');
 }
 public function updateMatch(Request $request,SupplierStatementLine $line) {
  abort_unless((int)$line->user_id===(int)auth()->id(),404);
  $data=$request->validate(['match_status'=>['required','in:unmatched,matched,review']]);
  $line->update($data); return back()->with('success','Reconciliation status updated.');
 }
 public function destroy(SupplierStatementLine $line) {
  abort_unless((int)$line->user_id===(int)auth()->id(),404); $line->delete();
  return back()->with('success','Statement entry deleted.');
 }
}
