<?php
namespace App\Http\Controllers;
use App\Models\LearnerStudyRoutineConsistencyAssessments;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
class LearnerStudyRoutineConsistencyAssessmentsController extends Controller {
 public function index(): View { $records=LearnerStudyRoutineConsistencyAssessments::latest()->paginate(15); return view('modules.learner_study_routine_consistency_assessments.index',compact('records')); }
 public function create(): View { return view('modules.learner_study_routine_consistency_assessments.create'); }
 public function store(Request $request): RedirectResponse {
  $data=$request->validate(['title'=>['nullable','string','max:180'],'review_notes'=>['nullable','string'],'rating'=>['nullable','integer','between:1,5'],'status'=>['required','string','in:pending,in_progress,completed']]);
  $data['user_id']=$request->user()?->id; LearnerStudyRoutineConsistencyAssessments::create($data);
  return redirect()->route('learner-study-routine-consistency-assessments.index')->with('success','Record created successfully.');
 }
 public function show(LearnerStudyRoutineConsistencyAssessments $record): View { return view('modules.learner_study_routine_consistency_assessments.show',compact('record')); }
 public function edit(LearnerStudyRoutineConsistencyAssessments $record): View { return view('modules.learner_study_routine_consistency_assessments.edit',compact('record')); }
 public function update(Request $request,LearnerStudyRoutineConsistencyAssessments $record): RedirectResponse {
  $data=$request->validate(['title'=>['nullable','string','max:180'],'review_notes'=>['nullable','string'],'rating'=>['nullable','integer','between:1,5'],'status'=>['required','string','in:pending,in_progress,completed']]);
  $record->update($data); return redirect()->route('learner-study-routine-consistency-assessments.index')->with('success','Record updated successfully.');
 }
 public function destroy(LearnerStudyRoutineConsistencyAssessments $record): RedirectResponse { $record->delete(); return redirect()->route('learner-study-routine-consistency-assessments.index')->with('success','Record deleted successfully.'); }
}
