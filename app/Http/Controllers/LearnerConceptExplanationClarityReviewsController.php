<?php
namespace App\Http\Controllers;
use App\Models\LearnerConceptExplanationClarityReviews;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
class LearnerConceptExplanationClarityReviewsController extends Controller {
 public function index(): View { $records=LearnerConceptExplanationClarityReviews::latest()->paginate(15); return view('modules.learner_concept_explanation_clarity_reviews.index',compact('records')); }
 public function create(): View { return view('modules.learner_concept_explanation_clarity_reviews.create'); }
 public function store(Request $request): RedirectResponse {
  $data=$request->validate(['title'=>['nullable','string','max:180'],'review_notes'=>['nullable','string'],'rating'=>['nullable','integer','between:1,5'],'status'=>['required','string','in:pending,in_progress,completed']]);
  $data['user_id']=$request->user()?->id; LearnerConceptExplanationClarityReviews::create($data);
  return redirect()->route('learner-concept-explanation-clarity-reviews.index')->with('success','Record created successfully.');
 }
 public function show(LearnerConceptExplanationClarityReviews $record): View { return view('modules.learner_concept_explanation_clarity_reviews.show',compact('record')); }
 public function edit(LearnerConceptExplanationClarityReviews $record): View { return view('modules.learner_concept_explanation_clarity_reviews.edit',compact('record')); }
 public function update(Request $request,LearnerConceptExplanationClarityReviews $record): RedirectResponse {
  $data=$request->validate(['title'=>['nullable','string','max:180'],'review_notes'=>['nullable','string'],'rating'=>['nullable','integer','between:1,5'],'status'=>['required','string','in:pending,in_progress,completed']]);
  $record->update($data); return redirect()->route('learner-concept-explanation-clarity-reviews.index')->with('success','Record updated successfully.');
 }
 public function destroy(LearnerConceptExplanationClarityReviews $record): RedirectResponse { $record->delete(); return redirect()->route('learner-concept-explanation-clarity-reviews.index')->with('success','Record deleted successfully.'); }
}
