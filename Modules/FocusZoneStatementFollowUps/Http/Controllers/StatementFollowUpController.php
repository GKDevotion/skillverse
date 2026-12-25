<?php
namespace Modules\FocusZoneStatementFollowUps\Http\Controllers;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Modules\FocusZoneSupplierStatementReconciliation\Models\SupplierStatementLine;
use Modules\FocusZoneStatementFollowUps\Models\StatementFollowUp;
class StatementFollowUpController extends Controller {
 public function index() {
  $followUps=StatementFollowUp::where('user_id',auth()->id())->with([])->latest()->paginate(20);
  $lines=SupplierStatementLine::where('user_id',auth()->id())->whereIn('match_status',['unmatched','review'])->latest('statement_date')->get();
  return view('focuszonestatementfollowups::index',compact('followUps','lines'));
 }
 public function store(Request $request) {
  $data=$request->validate([
   'statement_line_id'=>['required','integer'],'action_type'=>['required','in:contact_supplier,check_invoice,request_document,internal_review,other'],
   'subject'=>['required','string','max:180'],'details'=>['nullable','string','max:3000'],'due_on'=>['nullable','date'],
  ]);
  SupplierStatementLine::where('user_id',auth()->id())->findOrFail($data['statement_line_id']);
  $data['user_id']=auth()->id(); StatementFollowUp::create($data);
  return back()->with('success','Follow-up action created.');
 }
 public function update(Request $request,StatementFollowUp $followUp) {
  abort_unless((int)$followUp->user_id===(int)auth()->id(),404);
  $data=$request->validate(['status'=>['required','in:open,in_progress,completed,cancelled']]);
  $data['completed_at']=$data['status']==='completed'?now():null;
  $followUp->update($data); return back()->with('success','Follow-up updated.');
 }
 public function destroy(StatementFollowUp $followUp) {
  abort_unless((int)$followUp->user_id===(int)auth()->id(),404);
  $followUp->delete(); return back()->with('success','Follow-up deleted.');
 }
}
