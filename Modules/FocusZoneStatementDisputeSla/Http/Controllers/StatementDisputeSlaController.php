<?php
namespace Modules\FocusZoneStatementDisputeSla\Http\Controllers;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Modules\FocusZoneStatementDisputes\Models\StatementDispute;
class StatementDisputeSlaController extends Controller {
 public function edit(StatementDispute $case){$this->owned($case);return view('focuszonestatementdisputesla::edit',compact('case'));}
 public function update(Request $request,StatementDispute $case){
  $this->owned($case);
  $data=$request->validate([
   'response_due_at'=>['nullable','date'],
   'resolution_due_at'=>['nullable','date','after_or_equal:response_due_at'],
   'sla_priority'=>['required','in:standard,high,critical'],
  ]);
  $case->forceFill($data)->save();
  return back()->with('success','SLA targets saved.');
 }
 private function owned(StatementDispute $case):void{abort_unless((int)$case->user_id===(int)auth()->id(),404);}
}
