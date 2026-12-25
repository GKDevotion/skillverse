<?php
namespace Modules\FocusZoneStatementMatching\Http\Controllers;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Modules\FocusZoneSupplierInvoices\Models\SupplierInvoice;
use Modules\FocusZoneSupplierStatementReconciliation\Models\SupplierStatementLine;
use Modules\FocusZoneStatementMatchHistory\Services\StatementMatchHistoryService;
class StatementMatchingController extends Controller {
 public function index() {
  $lines=SupplierStatementLine::where('user_id',auth()->id())->whereIn('match_status',['unmatched','review'])->latest('statement_date')->paginate(20);
  $suggestions=[];
  foreach($lines as $line){
   $q=SupplierInvoice::where('user_id',auth()->id())->where('currency',$line->currency);
   if($line->reference_number) $q->where('invoice_number',$line->reference_number);
   else $q->where('supplier_name',$line->supplier_name)->where('invoice_total',max((float)$line->debit_amount,(float)$line->credit_amount));
   $suggestions[$line->id]=$q->limit(5)->get(['id','invoice_number','supplier_name','invoice_total','currency']);
  }
  return view('focuszonestatementmatching::index',compact('lines','suggestions'));
 }
 public function match(Request $request,SupplierStatementLine $line,StatementMatchHistoryService $history) {
  abort_unless((int)$line->user_id===(int)auth()->id(),404);
  $data=$request->validate(['invoice_id'=>['required','integer'],'note'=>['nullable','string','max:2000']]);
  $invoice=SupplierInvoice::where('user_id',auth()->id())->findOrFail($data['invoice_id']);
  abort_unless(strtoupper($invoice->currency)===strtoupper($line->currency),422,'Invoice and statement currencies must match.');
  $old=$line->match_status;
  DB::transaction(function()use($line,$invoice,$old,$data,$history){
   $line->invoice_id=$invoice->id;$line->match_status='matched';$line->save();
   $history->record(auth()->id(),$line->id,$invoice->id,'invoice_matched',$old,'matched',$data['note']??null);
  });
  return back()->with('success','Statement entry matched to invoice.');
 }
 public function unmatch(SupplierStatementLine $line,StatementMatchHistoryService $history) {
  abort_unless((int)$line->user_id===(int)auth()->id(),404);
  $old=$line->match_status;$invoiceId=$line->invoice_id;
  DB::transaction(function()use($line,$old,$invoiceId,$history){
   $line->invoice_id=null;$line->match_status='unmatched';$line->save();
   $history->record(auth()->id(),$line->id,$invoiceId,'invoice_unmatched',$old,'unmatched');
  });
  return back()->with('success','Invoice match removed.');
 }
}
