<?php
namespace Modules\FocusZoneStatementDisputeWorkflow\Http\Controllers;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Modules\FocusZoneStatementDisputes\Models\StatementDispute;
class StatementDisputeWorkflowController extends Controller {
 public function update(Request $request,StatementDispute $case){
  abort_unless((int)$case->user_id===(int)auth()->id(),404);
  $data=$request->validate(['status'=>['required','in:open,awaiting_supplier,under_review,on_hold,resolved,closed'],'workflow_note'=>['nullable','string','max:2000']]);
  abort_if($case->status==='resolved' && $data['status']!=='resolved',409,'Resolved cases cannot be reopened through this action.');
  DB::transaction(function()use($case,$data){$case->update(['status'=>$data['status']]);if(!empty($data['workflow_note'])){ \Modules\FocusZoneStatementDisputeUpdates\Models\StatementDisputeUpdate::create(['user_id'=>auth()->id(),'dispute_id'=>$case->id,'update_type'=>'internal_note','message'=>'Workflow status changed to '.$data['status'].': '.$data['workflow_note'],'occurred_at'=>now()]);}});
  return back()->with('success','Case workflow status updated.');
 }
}
