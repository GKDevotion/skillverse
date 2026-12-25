<?php
namespace Modules\FocusZoneStatementDisputes\Http\Controllers;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Modules\FocusZoneStatementDisputes\Models\StatementDispute;
use Modules\FocusZoneSupplierStatementReconciliation\Models\SupplierStatementLine;
class StatementDisputeController extends Controller {
 public function index(){ $cases=StatementDispute::where('user_id',auth()->id())->latest()->paginate(20);return view('focuszonestatementdisputes::index',compact('cases')); }
 public function create(){ $lines=SupplierStatementLine::where('user_id',auth()->id())->whereIn('match_status',['unmatched','review'])->latest('statement_date')->get();return view('focuszonestatementdisputes::create',compact('lines')); }
 public function store(Request $request){
  $data=$request->validate(['statement_line_id'=>['required','integer'],'reason'=>['required','in:incorrect_amount,duplicate_entry,missing_payment,wrong_supplier,incorrect_date,other'],'description'=>['required','string','max:5000'],'priority'=>['required','in:low,normal,high'],'target_resolution_on'=>['nullable','date']]);
  $line=SupplierStatementLine::where('user_id',auth()->id())->findOrFail($data['statement_line_id']);
  $data['user_id']=auth()->id();$data['case_number']='SD-'.now()->format('ymd').'-'.Str::upper(Str::random(6));$data['status']='open';
  StatementDispute::create($data);
  return redirect()->route('focus-zone-statement-disputes.index')->with('success','Dispute case created.');
 }
 public function show(StatementDispute $case){abort_unless((int)$case->user_id===(int)auth()->id(),404);$line=SupplierStatementLine::where('user_id',auth()->id())->findOrFail($case->statement_line_id);return view('focuszonestatementdisputes::show',compact('case','line'));}
 public function update(Request $request,StatementDispute $case){
  abort_unless((int)$case->user_id===(int)auth()->id(),404);
  $data=$request->validate(['priority'=>['required','in:low,normal,high'],'target_resolution_on'=>['nullable','date'],'description'=>['required','string','max:5000']]);
  $case->update($data);return back()->with('success','Dispute details updated.');
 }
}
