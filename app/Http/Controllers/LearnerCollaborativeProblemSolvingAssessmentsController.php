<?php
namespace App\Http\Controllers;
use App\Models\LearnerCollaborativeProblemSolvingAssessments;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
class LearnerCollaborativeProblemSolvingAssessmentsController extends Controller {
 public function index(): View { $records=LearnerCollaborativeProblemSolvingAssessments::latest()->paginate(15); return view('modules.learner_collaborative_problem_solving_assessments.index',compact('records')); }
 public function create(): View { return view('modules.learner_collaborative_problem_solving_assessments.create'); }
 public function store(Request $request): RedirectResponse {
  $data=$request->validate(['title'=>['nullable','string','max:180'],'review_notes'=>['nullable','string'],'rating'=>['nullable','integer','between:1,5'],'status'=>['required','string','in:pending,in_progress,completed']]);
  $data['user_id']=$request->user()?->id; LearnerCollaborativeProblemSolvingAssessments::create($data);
  return redirect()->route('learner-collaborative-problem-solving-assessments.index')->with('success','Record created successfully.');
 }
 public function show(LearnerCollaborativeProblemSolvingAssessments $record): View { return view('modules.learner_collaborative_problem_solving_assessments.show',compact('record')); }
 public function edit(LearnerCollaborativeProblemSolvingAssessments $record): View { return view('modules.learner_collaborative_problem_solving_assessments.edit',compact('record')); }
 public function update(Request $request,LearnerCollaborativeProblemSolvingAssessments $record): RedirectResponse {
  $data=$request->validate(['title'=>['nullable','string','max:180'],'review_notes'=>['nullable','string'],'rating'=>['nullable','integer','between:1,5'],'status'=>['required','string','in:pending,in_progress,completed']]);
  $record->update($data); return redirect()->route('learner-collaborative-problem-solving-assessments.index')->with('success','Record updated successfully.');
 }
 public function destroy(LearnerCollaborativeProblemSolvingAssessments $record): RedirectResponse { $record->delete(); return redirect()->route('learner-collaborative-problem-solving-assessments.index')->with('success','Record deleted successfully.'); }
}
