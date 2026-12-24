<?php
namespace Modules\CourseModeration\Http\Controllers;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
class CourseModerationController extends Controller
{
 public function index(){ $drafts=DB::table('curriculum_drafts')->whereIn('status',['submitted','changes_requested'])->orderBy('submitted_at')->paginate(20); return view('course-moderation::index',compact('drafts')); }
 public function review(Request $request,int $draftId){
  $data=$request->validate(['decision'=>['required','in:approved,changes_requested,rejected'],'admin_feedback'=>['nullable','string','max:5000']]);
  DB::transaction(function() use($data,$draftId,$request){
   $draft=DB::table('curriculum_drafts')->where('id',$draftId)->whereIn('status',['submitted','changes_requested'])->lockForUpdate()->first(); abort_unless($draft,404);
   DB::table('curriculum_drafts')->where('id',$draftId)->update(['status'=>$data['decision'],'admin_feedback'=>$data['admin_feedback']??null,'reviewed_at'=>now(),'updated_at'=>now()]);
   DB::table('curriculum_review_logs')->insert(['curriculum_draft_id'=>$draftId,'reviewer_id'=>$request->user()->id,'decision'=>$data['decision'],'feedback'=>$data['admin_feedback']??null,'created_at'=>now(),'updated_at'=>now()]);
  });
  return back()->with('success','Review decision and audit entry saved. Approval does not automatically publish a course into the catalogue.');
 }
 public function history(int $draftId){ $draft=DB::table('curriculum_drafts')->where('id',$draftId)->first(); abort_unless($draft,404); $logs=DB::table('curriculum_review_logs')->where('curriculum_draft_id',$draftId)->orderByDesc('created_at')->paginate(20); return view('course-moderation::history',compact('draft','logs')); }
}
