<?php

namespace Modules\CourseModeration\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CourseModerationController extends Controller
{
    public function index()
    {
        // This module intentionally does not query the unknown Package 05 course schema.
        // It provides a safe review queue for curriculum drafts created by Package 40.
        $drafts=DB::table('curriculum_drafts')->whereIn('status',['submitted','changes_requested'])->orderBy('submitted_at')->paginate(20);
        return view('course-moderation::index',compact('drafts'));
    }

    public function review(Request $request,int $draftId)
    {
        $data=$request->validate([
            'decision'=>['required','in:approved,changes_requested,rejected'],
            'admin_feedback'=>['nullable','string','max:5000'],
        ]);
        $updated=DB::table('curriculum_drafts')->where('id',$draftId)->whereIn('status',['submitted','changes_requested'])->update([
            'status'=>$data['decision'],
            'admin_feedback'=>$data['admin_feedback']??null,
            'reviewed_at'=>now(),
            'updated_at'=>now(),
        ]);
        abort_unless($updated,404);
        return back()->with('success','Curriculum review saved. Approval does not automatically publish a course into the existing catalogue.');
    }
}
