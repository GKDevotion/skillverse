<?php
namespace App\Http\Controllers;
use App\Models\LearningActivityAccessibilityAssessments;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
class LearningActivityAccessibilityAssessmentsController extends Controller
{
    public function index(Request $request): View
    {
        $records = LearningActivityAccessibilityAssessments::where('user_id',$request->user()->id)->latest()->paginate(15)->withQueryString();
        return view('modules.learning_activity_accessibility_assessments.index',compact('records'));
    }
    public function create(): View { return view('modules.learning_activity_accessibility_assessments.form',['record'=>new LearningActivityAccessibilityAssessments()]); }
    public function store(Request $request): RedirectResponse
    {
        $data=$request->validate([
            'title'=>['required','string','max:180'],
            'reference'=>['nullable','string','max:100'],
            'status'=>['required','in:pending,in_progress,completed,on_hold'],
            'due_date'=>['nullable','date'],'notes'=>['nullable','string','max:10000'],
        ]);
        $request->user()->learning_activity_accessibility_assessments()->create($data);
        return redirect()->route('sv.p632.index')->with('success','Record created successfully.');
    }
    public function show(Request $request,LearningActivityAccessibilityAssessments $record): View
    {
        abort_unless($record->user_id===$request->user()->id,403);
        return view('modules.learning_activity_accessibility_assessments.show',compact('record'));
    }
    public function edit(Request $request,LearningActivityAccessibilityAssessments $record): View
    {
        abort_unless($record->user_id===$request->user()->id,403);
        return view('modules.learning_activity_accessibility_assessments.form',compact('record'));
    }
    public function update(Request $request,LearningActivityAccessibilityAssessments $record): RedirectResponse
    {
        abort_unless($record->user_id===$request->user()->id,403);
        $record->update($request->validate([
            'title'=>['required','string','max:180'],
            'reference'=>['nullable','string','max:100'],
            'status'=>['required','in:pending,in_progress,completed,on_hold'],
            'due_date'=>['nullable','date'],'notes'=>['nullable','string','max:10000'],
        ]));
        return redirect()->route('sv.p632.index')->with('success','Record updated successfully.');
    }
    public function destroy(Request $request,LearningActivityAccessibilityAssessments $record): RedirectResponse
    {
        abort_unless($record->user_id===$request->user()->id,403);
        $record->delete();
        return redirect()->route('sv.p632.index')->with('success','Record deleted successfully.');
    }
}
