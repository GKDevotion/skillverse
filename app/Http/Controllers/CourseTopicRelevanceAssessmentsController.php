<?php
namespace App\Http\Controllers;
use App\Models\CourseTopicRelevanceAssessments;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
class CourseTopicRelevanceAssessmentsController extends Controller
{
    public function index(Request $request): View
    {
        $records = CourseTopicRelevanceAssessments::where('user_id',$request->user()->id)->latest()->paginate(15)->withQueryString();
        return view('modules.course_topic_relevance_assessments.index',compact('records'));
    }
    public function create(): View { return view('modules.course_topic_relevance_assessments.form',['record'=>new CourseTopicRelevanceAssessments()]); }
    public function store(Request $request): RedirectResponse
    {
        $data=$request->validate([
            'title'=>['required','string','max:180'],
            'reference'=>['nullable','string','max:100'],
            'status'=>['required','in:pending,in_progress,completed,on_hold'],
            'due_date'=>['nullable','date'],'notes'=>['nullable','string','max:10000'],
        ]);
        $request->user()->course_topic_relevance_assessments()->create($data);
        return redirect()->route('sv.p630.index')->with('success','Record created successfully.');
    }
    public function show(Request $request,CourseTopicRelevanceAssessments $record): View
    {
        abort_unless($record->user_id===$request->user()->id,403);
        return view('modules.course_topic_relevance_assessments.show',compact('record'));
    }
    public function edit(Request $request,CourseTopicRelevanceAssessments $record): View
    {
        abort_unless($record->user_id===$request->user()->id,403);
        return view('modules.course_topic_relevance_assessments.form',compact('record'));
    }
    public function update(Request $request,CourseTopicRelevanceAssessments $record): RedirectResponse
    {
        abort_unless($record->user_id===$request->user()->id,403);
        $record->update($request->validate([
            'title'=>['required','string','max:180'],
            'reference'=>['nullable','string','max:100'],
            'status'=>['required','in:pending,in_progress,completed,on_hold'],
            'due_date'=>['nullable','date'],'notes'=>['nullable','string','max:10000'],
        ]));
        return redirect()->route('sv.p630.index')->with('success','Record updated successfully.');
    }
    public function destroy(Request $request,CourseTopicRelevanceAssessments $record): RedirectResponse
    {
        abort_unless($record->user_id===$request->user()->id,403);
        $record->delete();
        return redirect()->route('sv.p630.index')->with('success','Record deleted successfully.');
    }
}
