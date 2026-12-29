<?php
namespace App\Http\Controllers;
use App\Models\LearnerPracticeFeedbackUsefulnessAssessments;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;
class LearnerPracticeFeedbackUsefulnessAssessmentsController extends Controller {
 public function index(): View { $records=LearnerPracticeFeedbackUsefulnessAssessments::latest()->paginate(15); return view('modules.learner_practice_feedback_usefulness_assessments.index',compact('records')); }
 public function create(): View { return view('modules.learner_practice_feedback_usefulness_assessments.create'); }
 public function store(Request $request): RedirectResponse {
  $data=$request->validate(['title'=>['nullable','string','max:180'],'review_notes'=>['nullable','string'],'rating'=>['nullable','integer','between:1,5'],'status'=>['required','in:pending,in_progress,completed']]);
  $data['user_id']=$request->user()?->id; LearnerPracticeFeedbackUsefulnessAssessments::create($data);
  return redirect()->route('learner-practice-feedback-usefulness-assessments.index')->with('success','Record created.');
 }
 public function show(LearnerPracticeFeedbackUsefulnessAssessments $record): View { return view('modules.learner_practice_feedback_usefulness_assessments.show',compact('record')); }
 public function edit(LearnerPracticeFeedbackUsefulnessAssessments $record): View { return view('modules.learner_practice_feedback_usefulness_assessments.edit',compact('record')); }
 public function update(Request $request,LearnerPracticeFeedbackUsefulnessAssessments $record): RedirectResponse {
  $data=$request->validate(['title'=>['nullable','string','max:180'],'review_notes'=>['nullable','string'],'rating'=>['nullable','integer','between:1,5'],'status'=>['required','in:pending,in_progress,completed']]);
  $record->update($data); return redirect()->route('learner-practice-feedback-usefulness-assessments.index')->with('success','Record updated.');
 }
 public function destroy(LearnerPracticeFeedbackUsefulnessAssessments $record): RedirectResponse { $record->delete(); return redirect()->route('learner-practice-feedback-usefulness-assessments.index')->with('success','Record deleted.'); }
}
