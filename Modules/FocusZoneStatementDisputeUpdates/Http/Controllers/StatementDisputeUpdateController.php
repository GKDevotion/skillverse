<?php
namespace Modules\FocusZoneStatementDisputeUpdates\Http\Controllers;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Modules\FocusZoneStatementDisputes\Models\StatementDispute;
use Modules\FocusZoneStatementDisputeUpdates\Models\StatementDisputeUpdate;
class StatementDisputeUpdateController extends Controller {
 public function index(StatementDispute $case){$this->owned($case);$updates=StatementDisputeUpdate::where('user_id',auth()->id())->where('dispute_id',$case->id)->latest('occurred_at')->latest()->paginate(25);return view('focuszonestatementdisputeupdates::index',compact('case','updates'));}
 public function store(Request $request,StatementDispute $case){$this->owned($case);$data=$request->validate(['update_type'=>['required','in:call,email,meeting,supplier_reply,internal_note,other'],'message'=>['required','string','max:5000'],'occurred_at'=>['nullable','date']]);$data['user_id']=auth()->id();$data['dispute_id']=$case->id;StatementDisputeUpdate::create($data);return back()->with('success','Case update recorded.');}
 private function owned(StatementDispute $case):void{abort_unless((int)$case->user_id===(int)auth()->id(),404);}
}
