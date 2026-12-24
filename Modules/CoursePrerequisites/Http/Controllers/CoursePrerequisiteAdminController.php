<?php

namespace Modules\CoursePrerequisites\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Modules\CoursePrerequisites\Models\CoursePrerequisite;

class CoursePrerequisiteAdminController extends Controller
{
    public function index(Request $request)
    {
        $courseId=$request->integer('course_id');
        $items=CoursePrerequisite::when($courseId,fn($q)=>$q->where('course_id',$courseId))->latest()->paginate(25);
        return view('course-prerequisites::admin.index',compact('items','courseId'));
    }

    public function store(Request $request)
    {
        $data=$request->validate([
            'course_id'=>['required','integer','min:1'],
            'prerequisite_course_id'=>['required','integer','min:1','different:course_id'],
            'is_required'=>['nullable','boolean'],
        ]);
        CoursePrerequisite::updateOrCreate(
            ['course_id'=>$data['course_id'],'prerequisite_course_id'=>$data['prerequisite_course_id']],
            ['is_required'=>(bool)($data['is_required']??false)]
        );
        return back()->with('success','Prerequisite saved.');
    }

    public function destroy(CoursePrerequisite $prerequisite)
    {
        $prerequisite->delete();
        return back()->with('success','Prerequisite removed.');
    }
}
