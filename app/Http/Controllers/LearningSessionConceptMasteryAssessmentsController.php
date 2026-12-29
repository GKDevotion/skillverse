<?php
namespace App\Http\Controllers;
use App\Models\LearningSessionConceptMasteryAssessments;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
class LearningSessionConceptMasteryAssessmentsController extends Controller {
 public function index(): View { $records=LearningSessionConceptMasteryAssessments::latest()->paginate(15); return view('modules.learning_session_concept_mastery_assessments.index',compact('records')); }
 public function create(): View { return view('modules.learning_session_concept_mastery_assessments.create'); }
 public function store(Request $request): RedirectResponse {
  $data=$request->validate(['title'=>['nullable','string','max:180'],'review_notes'=>['nullable','string'],'rating'=>['nullable','integer','between:1,5'],'status'=>['required','string','in:pending,in_progress,completed']]);
  $data['user_id']=$request->user()?->id; LearningSessionConceptMasteryAssessments::create($data);
  return redirect()->route('learning-session-concept-mastery-assessments.index')->with('success','Record created successfully.');
 }
 public function show(LearningSessionConceptMasteryAssessments $record): View { return view('modules.learning_session_concept_mastery_assessments.show',compact('record')); }
 public function edit(LearningSessionConceptMasteryAssessments $record): View { return view('modules.learning_session_concept_mastery_assessments.edit',compact('record')); }
 public function update(Request $request,LearningSessionConceptMasteryAssessments $record): RedirectResponse {
  $data=$request->validate(['title'=>['nullable','string','max:180'],'review_notes'=>['nullable','string'],'rating'=>['nullable','integer','between:1,5'],'status'=>['required','string','in:pending,in_progress,completed']]);
  $record->update($data); return redirect()->route('learning-session-concept-mastery-assessments.index')->with('success','Record updated successfully.');
 }
 public function destroy(LearningSessionConceptMasteryAssessments $record): RedirectResponse { $record->delete(); return redirect()->route('learning-session-concept-mastery-assessments.index')->with('success','Record deleted successfully.'); }
}
