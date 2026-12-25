<?php
namespace Modules\FocusZoneStatementDisputeEscalations\Http\Controllers;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Modules\FocusZoneStatementDisputes\Models\StatementDispute;
use Modules\FocusZoneStatementDisputeEscalations\Models\StatementDisputeEscalation;
use Modules\FocusZoneStatementDisputeUpdates\Models\StatementDisputeUpdate;
class StatementDisputeEscalationController extends Controller {
 public function index(StatementDispute $case){$this->owned($case);$history=StatementDisputeEscalation::where('user_id',auth()->id())->where('dispute_id',$case->id)->latest('escalated_at')->get();return view('focuszonestatementdisputeescalations::index',compact('case','history'));}
 public function store(Request $request,StatementDispute $case){
  $this->owned($case);abort_if(in_array($case->status,['resolved','closed'],true),409,'Closed cases cannot be escalated.');
  $data=$request->validate(['escalation_level'=>['required','in:level_1,level_2,management'],'trigger_type'=>['required','in:response_overdue,resolution_overdue,risk_review,manual'],'note'=>['nullable','string','max:3000']]);
  DB::transaction(function()use($case,$data){
   StatementDisputeEscalation::create(['user_id'=>auth()->id(),'dispute_id'=>$case->id,'escalation_level'=>$data['escalation_level'],'trigger_type'=>$data['trigger_type'],'note'=>$data['note']??null,'escalated_at'=>now()]);
   StatementDisputeUpdate::create(['user_id'=>auth()->id(),'dispute_id'=>$case->id,'update_type'=>'internal_note','message'=>'Escalated to '.$data['escalation_level'].' ('.$data['trigger_type'].'). '.($data['note']??''),'occurred_at'=>now()]);
  });
  return back()->with('success','Escalation recorded.');
 }
 private function owned(StatementDispute $case):void{abort_unless((int)$case->user_id===(int)auth()->id(),404);}
}
