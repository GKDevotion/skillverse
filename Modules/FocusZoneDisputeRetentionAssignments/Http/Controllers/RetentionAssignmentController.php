<?php
namespace Modules\FocusZoneDisputeRetentionAssignments\Http\Controllers;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Modules\FocusZoneDisputeRetentionAssignments\Models\DisputeRetentionAssignment;
use Modules\FocusZoneDisputeRetentionPolicies\Models\DisputeRetentionPolicy;
class RetentionAssignmentController extends Controller{
 public function index(){
  $assignments=DisputeRetentionAssignment::with('policy')->where('user_id',auth()->id())->latest('assigned_at')->paginate(20);
  $policies=DisputeRetentionPolicy::where('user_id',auth()->id())->where('is_active',true)->orderBy('name')->get();
  return view('focus-zone-retention-assignments.index',compact('assignments','policies'));
 }
 public function store(Request $r,int $archive){
  $d=$r->validate(['policy_id'=>'required|integer','notes'=>'nullable|string|max:3000']);
  $this->ownedArchive($archive);
  $policy=DisputeRetentionPolicy::where('user_id',auth()->id())->where('is_active',true)->findOrFail($d['policy_id']);
  DisputeRetentionAssignment::updateOrCreate(['user_id'=>auth()->id(),'archive_id'=>$archive],['policy_id'=>$policy->id,'assigned_at'=>Carbon::now(),'assigned_by'=>auth()->id(),'notes'=>$d['notes']??null]);
  return back()->with('success','Retention policy assigned.');
 }
 public function update(Request $r,DisputeRetentionAssignment $assignment){
  $this->owner($assignment);$d=$r->validate(['policy_id'=>'required|integer','notes'=>'nullable|string|max:3000']);
  $policy=DisputeRetentionPolicy::where('user_id',auth()->id())->where('is_active',true)->findOrFail($d['policy_id']);
  $assignment->update(['policy_id'=>$policy->id,'assigned_at'=>Carbon::now(),'assigned_by'=>auth()->id(),'notes'=>$d['notes']??null]);
  return back()->with('success','Assignment updated.');
 }
 public function destroy(DisputeRetentionAssignment $assignment){$this->owner($assignment);$assignment->delete();return back()->with('success','Assignment removed. Archive retained.');}
 private function ownedArchive(int $id):void{abort_unless(DB::table('focus_zone_dispute_archives')->where('id',$id)->where('user_id',auth()->id())->exists(),404);}
 private function owner(DisputeRetentionAssignment $a):void{abort_unless((int)$a->user_id===(int)auth()->id(),404);$this->ownedArchive((int)$a->archive_id);}
}
