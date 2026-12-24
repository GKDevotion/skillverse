<?php

namespace Modules\CurriculumBuilder\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Modules\CurriculumBuilder\Models\CurriculumDraft;
use Modules\CurriculumBuilder\Models\CurriculumDraftSection;
use Modules\CurriculumBuilder\Models\CurriculumDraftLesson;

class CurriculumDraftController extends Controller
{
    public function index(Request $request)
    {
        $drafts = CurriculumDraft::with('sections.lessons')->where('instructor_id',$request->user()->id)->latest()->paginate(10);
        return view('curriculum-builder::index',compact('drafts'));
    }

    public function store(Request $request)
    {
        $data=$request->validate([
            'title'=>['required','string','max:180'],
            'summary'=>['nullable','string','max:3000'],
            'level'=>['required',Rule::in(['beginner','intermediate','advanced','all_levels'])],
        ]);
        $slug=Str::slug($data['title']).'-'.Str::lower(Str::random(6));
        $draft=CurriculumDraft::create($data+['slug'=>$slug,'instructor_id'=>$request->user()->id]);
        return redirect()->route('curriculum-builder.show',$draft)->with('success','Curriculum draft created.');
    }

    public function show(Request $request,CurriculumDraft $draft)
    {
        abort_unless((int)$draft->instructor_id===(int)$request->user()->id,404);
        $draft->load('sections.lessons');
        return view('curriculum-builder::show',compact('draft'));
    }

    public function addSection(Request $request,CurriculumDraft $draft)
    {
        abort_unless((int)$draft->instructor_id===(int)$request->user()->id,404);
        abort_unless($draft->status==='draft',403);
        $data=$request->validate(['title'=>['required','string','max:180']]);
        $draft->sections()->create($data+['sort_order'=>$draft->sections()->count()]);
        return back()->with('success','Section added.');
    }

    public function addLesson(Request $request,CurriculumDraft $draft,CurriculumDraftSection $section)
    {
        abort_unless((int)$draft->instructor_id===(int)$request->user()->id && (int)$section->curriculum_draft_id===(int)$draft->id,404);
        abort_unless($draft->status==='draft',403);
        $data=$request->validate([
            'title'=>['required','string','max:180'],
            'summary'=>['nullable','string','max:1000'],
            'content_type'=>['required',Rule::in(['text','video_url','external_link'])],
            'content'=>['nullable','string','max:20000'],
            'duration_minutes'=>['required','integer','min:1','max:600'],
        ]);
        $section->lessons()->create($data+['sort_order'=>$section->lessons()->count()]);
        return back()->with('success','Lesson added.');
    }

    public function submit(Request $request,CurriculumDraft $draft)
    {
        abort_unless((int)$draft->instructor_id===(int)$request->user()->id,404);
        abort_unless($draft->status==='draft',403);
        abort_unless($draft->sections()->whereHas('lessons')->exists(),422,'Add at least one section with a lesson before submitting.');
        $draft->update(['status'=>'submitted','submitted_at'=>now()]);
        return back()->with('success','Curriculum submitted for review.');
    }
}
