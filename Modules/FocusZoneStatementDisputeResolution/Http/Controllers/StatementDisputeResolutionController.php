<?php
namespace Modules\FocusZoneStatementDisputeResolution\Http\Controllers;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Modules\FocusZoneStatementDisputes\Models\StatementDispute;
use Modules\FocusZoneStatementDisputeResolution\Models\StatementDisputeResolution;
class StatementDisputeResolutionController extends Controller {
 public function create(StatementDispute $case){abort_unless((int)$case->user_id===(int)auth()->id(),404);abort_if($case->status==='resolved',409,'This case is already resolved.');return view('focuszonestatementdisputeresolution::create',compact('case'));}
 public function store(Request $request,StatementDispute $case){
  abort_unless((int)$case->user_id===(int)auth()->id(),404);abort_if($case->status==='resolved',409,'This case is already resolved.');
  $data=$request->validate(['outcome'=>['required','in:corrected,credit_issued,payment_confirmed,statement_reissued,no_change,other'],'resolution_note'=>['required','string','max:5000'],'resolved_on'=>['required','date']]);
  DB::transaction(function()use($case,$data){StatementDisputeResolution::updateOrCreate(['user_id'=>auth()->id(),'dispute_id'=>$case->id],$data);$case->update(['status'=>'resolved']);});
  return redirect()->route('focus-zone-statement-disputes.show',$case)->with('success','Resolution recorded and case marked resolved.');
 }
}
