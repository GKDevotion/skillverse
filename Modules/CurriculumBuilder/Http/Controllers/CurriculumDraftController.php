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
        $drafts=CurriculumDraft::with('sections.lessons')->where('instructor_id',$request->user()->id)->latest()->paginate(10);
        return view('curriculum-builder::index',compact('drafts'));
    }

    public function store(Request $request)
    {
        $data=$request->validate(['title'=>['required','string','max:180'],'summary'=>['nullable','string','max:3000'],'level'=>['required',Rule::in(['beginner','intermediate','advanced','all_levels'])]]);
        $draft=CurriculumDraft::create($data+['slug'=>Str::slug($data['title']).'-'.Str::lower(Str::random(6)),'instructor_id'=>$request->user()->id]);
        return redirect()->route('curriculum-builder.show',$draft)->with('success','Curriculum draft created.');
    }

    public function show(Request $request,CurriculumDraft $draft)
    {
        $this->own($request,$draft); $draft->load('sections.lessons');
        return view('curriculum-builder::show',compact('draft'));
    }

    public function addSection(Request $request,CurriculumDraft $draft)
    {
        $this->editable($request,$draft); $data=$request->validate(['title'=>['required','string','max:180']]);
        $draft->sections()->create($data+['sort_order'=>$draft->sections()->count()]);
        return back()->with('success','Section added.');
    }

    public function updateSection(Request $request,CurriculumDraft $draft,CurriculumDraftSection $section)
    {
        $this->sectionEditable($request,$draft,$section); $data=$request->validate(['title'=>['required','string','max:180']]);
        $section->update($data); return back()->with('success','Section updated.');
    }

    public function deleteSection(Request $request,CurriculumDraft $draft,CurriculumDraftSection $section)
    {
        $this->sectionEditable($request,$draft,$section);
        DB::transaction(function() use($section){ $section->lessons()->delete(); $section->delete(); });
        return back()->with('success','Section and its lessons deleted.');
    }

    public function addLesson(Request $request,CurriculumDraft $draft,CurriculumDraftSection $section)
    {
        $this->sectionEditable($request,$draft,$section);
        $data=$request->validate(['title'=>['required','string','max:180'],'summary'=>['nullable','string','max:1000'],'content_type'=>['required',Rule::in(['text','video_url','external_link'])],'content'=>['nullable','string','max:20000'],'duration_minutes'=>['required','integer','min:1','max:600']]);
        if(in_array($data['content_type'],['video_url','external_link'],true) && !empty($data['content']) && !filter_var($data['content'],FILTER_VALIDATE_URL)) return back()->withErrors(['content'=>'Enter a valid URL for this lesson type.'])->withInput();
        $section->lessons()->create($data+['sort_order'=>$section->lessons()->count()]);
        return back()->with('success','Lesson added.');
    }

    public function updateLesson(Request $request,CurriculumDraft $draft,CurriculumDraftSection $section,CurriculumDraftLesson $lesson)
    {
        $this->lessonEditable($request,$draft,$section,$lesson);
        $data=$request->validate(['title'=>['required','string','max:180'],'summary'=>['nullable','string','max:1000'],'content_type'=>['required',Rule::in(['text','video_url','external_link'])],'content'=>['nullable','string','max:20000'],'duration_minutes'=>['required','integer','min:1','max:600']]);
        if(in_array($data['content_type'],['video_url','external_link'],true) && !empty($data['content']) && !filter_var($data['content'],FILTER_VALIDATE_URL)) return back()->withErrors(['content'=>'Enter a valid URL for this lesson type.'])->withInput();
        $lesson->update($data); return back()->with('success','Lesson updated.');
    }

    public function deleteLesson(Request $request,CurriculumDraft $draft,CurriculumDraftSection $section,CurriculumDraftLesson $lesson)
    {
        $this->lessonEditable($request,$draft,$section,$lesson); $lesson->delete();
        return back()->with('success','Lesson deleted.');
    }

    public function moveSection(Request $request,CurriculumDraft $draft,CurriculumDraftSection $section)
    {
        $this->sectionEditable($request,$draft,$section); $direction=$request->validate(['direction'=>['required',Rule::in(['up','down'])]])['direction'];
        $items=$draft->sections()->orderBy('sort_order')->orderBy('id')->get(); $this->swap($items,$section->id,$direction);
        return back()->with('success','Section order updated.');
    }

    public function moveLesson(Request $request,CurriculumDraft $draft,CurriculumDraftSection $section,CurriculumDraftLesson $lesson)
    {
        $this->lessonEditable($request,$draft,$section,$lesson); $direction=$request->validate(['direction'=>['required',Rule::in(['up','down'])]])['direction'];
        $items=$section->lessons()->orderBy('sort_order')->orderBy('id')->get(); $this->swap($items,$lesson->id,$direction);
        return back()->with('success','Lesson order updated.');
    }

    private function swap($items,$id,$direction): void
    {
        $index=$items->search(fn($item)=>(int)$item->id===(int)$id); if($index===false) abort(404);
        $other=$direction==='up'?$index-1:$index+1; if(!isset($items[$other])) return;
        DB::transaction(function() use($items,$index,$other){ $a=$items[$index]; $b=$items[$other]; $aOrder=$a->sort_order; $bOrder=$b->sort_order; $a->update(['sort_order'=>-1]); $b->update(['sort_order'=>$aOrder]); $a->update(['sort_order'=>$bOrder]); });
    }

    public function submit(Request $request,CurriculumDraft $draft)
    {
        $this->editable($request,$draft); abort_unless($draft->sections()->whereHas('lessons')->exists(),422,'Add at least one section with a lesson before submitting.');
        $draft->update(['status'=>'submitted','submitted_at'=>now()]);
        return back()->with('success','Curriculum submitted for review.');
    }
    private function own(Request $r,CurriculumDraft $d): void { abort_unless((int)$d->instructor_id===(int)$r->user()->id,404); }
    private function editable(Request $r,CurriculumDraft $d): void { $this->own($r,$d); abort_unless($d->status==='draft',403); }
    private function sectionEditable(Request $r,CurriculumDraft $d,CurriculumDraftSection $s): void { $this->editable($r,$d); abort_unless((int)$s->curriculum_draft_id===(int)$d->id,404); }
    private function lessonEditable(Request $r,CurriculumDraft $d,CurriculumDraftSection $s,CurriculumDraftLesson $l): void { $this->sectionEditable($r,$d,$s); abort_unless((int)$l->section_id===(int)$s->id,404); }
}
