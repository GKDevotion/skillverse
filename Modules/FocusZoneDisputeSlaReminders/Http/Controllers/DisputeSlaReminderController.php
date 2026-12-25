<?php
namespace Modules\FocusZoneDisputeSlaReminders\Http\Controllers;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Modules\FocusZoneStatementDisputes\Models\StatementDispute;
use Modules\FocusZoneDisputeSlaReminders\Models\DisputeSlaReminder;
class DisputeSlaReminderController extends Controller {
 public function index(){ $items=DisputeSlaReminder::where('user_id',auth()->id())->latest('recorded_at')->paginate(25);return view('focuszonedisputeslareminders::index',compact('items')); }
 public function generate(){
  $userId=auth()->id();$now=now();$cases=StatementDispute::where('user_id',$userId)->whereNotIn('status',['resolved','closed'])->where(function($q)use($now){$q->whereNotNull('response_due_at')->where('response_due_at','<=',$now)->orWhere(function($x)use($now){$x->whereNotNull('resolution_due_at')->where('resolution_due_at','<=',$now);});})->get();
  $created=0;
  DB::transaction(function()use($cases,$userId,&$created){foreach($cases as $case){foreach(['response'=>'response_due_at','resolution'=>'resolution_due_at'] as $type=>$field){$due=$case->{$field};if(!$due||$due->isFuture())continue;$exists=DisputeSlaReminder::where('user_id',$userId)->where('dispute_id',$case->id)->where('reminder_type',$type)->where('due_at',$due)->exists();if(!$exists){DisputeSlaReminder::create(['user_id'=>$userId,'dispute_id'=>$case->id,'reminder_type'=>$type,'due_at'=>$due,'recorded_at'=>now(),'status'=>'recorded','note'=>'Due-date reminder generated manually.']);$created++;}}}});
  return redirect()->route('focus-zone-dispute-sla-reminders.index')->with('success',$created.' reminder record(s) generated.');
 }
 public function update(Request $request,DisputeSlaReminder $reminder){abort_unless((int)$reminder->user_id===(int)auth()->id(),404);$data=$request->validate(['status'=>['required','in:recorded,reviewed,actioned,dismissed'],'note'=>['nullable','string','max:2000']]);$reminder->update($data);return back()->with('success','Reminder record updated.');}
}
