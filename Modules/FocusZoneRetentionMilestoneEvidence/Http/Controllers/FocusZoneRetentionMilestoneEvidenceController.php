<?php
namespace Modules\FocusZoneRetentionMilestoneEvidence\Http\Controllers;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Modules\FocusZoneRetentionMilestoneEvidence\Models\RetentionMilestoneEvidence;
class FocusZoneRetentionMilestoneEvidenceController extends Controller {
 public function index(Request $r) {
  $uid=(int)$r->user()->id;
  $milestones=DB::table('focus_zone_retention_action_milestones')->where('user_id',$uid)->orderBy('milestone_title')->get();
  $items=RetentionMilestoneEvidence::where('user_id',$uid)->latest()->paginate(20);
  return view('focus-zone-retention-milestone-evidence::index',compact('milestones','items'));
 }
 public function store(Request $r) {
  $d=$r->validate(['milestone_id'=>['required','integer'],'evidence_file'=>['required','file','mimes:pdf,jpg,jpeg,png','max:10240']]);
  $uid=(int)$r->user()->id;
  abort_unless(DB::table('focus_zone_retention_action_milestones')->where('id',$d['milestone_id'])->where('user_id',$uid)->exists(),404);
  $f=$r->file('evidence_file'); $path=$f->store('private/retention-milestone-evidence/'.$uid,'local');
  RetentionMilestoneEvidence::create(['user_id'=>$uid,'milestone_id'=>$d['milestone_id'],'original_name'=>$f->getClientOriginalName(),'stored_path'=>$path,'mime_type'=>$f->getMimeType()?:'application/octet-stream','file_size'=>$f->getSize(),'disk'=>'local']);
  return back()->with('success','Evidence uploaded to private local storage.');
 }
 public function download(Request $r, RetentionMilestoneEvidence $e) {
  abort_unless((int)$e->user_id===(int)$r->user()->id,404);
  abort_unless(Storage::disk($e->disk)->exists($e->stored_path),404);
  return Storage::disk($e->disk)->download($e->stored_path,$e->original_name);
 }
 public function destroy(Request $r, RetentionMilestoneEvidence $e) {
  abort_unless((int)$e->user_id===(int)$r->user()->id,404);
  Storage::disk($e->disk)->delete($e->stored_path); $e->delete(); return back()->with('success','Evidence deleted.');
 }
}