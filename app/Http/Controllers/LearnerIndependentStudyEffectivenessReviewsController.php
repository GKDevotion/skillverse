<?php
namespace App\Http\Controllers;
use App\Models\LearnerIndependentStudyEffectivenessReviews;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;
class LearnerIndependentStudyEffectivenessReviewsController extends Controller {
 public function index(): View { $records=LearnerIndependentStudyEffectivenessReviews::latest()->paginate(15); return view('modules.learner_independent_study_effectiveness_reviews.index',compact('records')); }
 public function create(): View { return view('modules.learner_independent_study_effectiveness_reviews.create'); }
 public function store(Request $request): RedirectResponse {
  $data=$request->validate(['title'=>['nullable','string','max:180'],'review_notes'=>['nullable','string'],'rating'=>['nullable','integer','between:1,5'],'status'=>['required','in:pending,in_progress,completed']]);
  $data['user_id']=$request->user()?->id; LearnerIndependentStudyEffectivenessReviews::create($data);
  return redirect()->route('learner-independent-study-effectiveness-reviews.index')->with('success','Record created.');
 }
 public function show(LearnerIndependentStudyEffectivenessReviews $record): View { return view('modules.learner_independent_study_effectiveness_reviews.show',compact('record')); }
 public function edit(LearnerIndependentStudyEffectivenessReviews $record): View { return view('modules.learner_independent_study_effectiveness_reviews.edit',compact('record')); }
 public function update(Request $request,LearnerIndependentStudyEffectivenessReviews $record): RedirectResponse {
  $data=$request->validate(['title'=>['nullable','string','max:180'],'review_notes'=>['nullable','string'],'rating'=>['nullable','integer','between:1,5'],'status'=>['required','in:pending,in_progress,completed']]);
  $record->update($data); return redirect()->route('learner-independent-study-effectiveness-reviews.index')->with('success','Record updated.');
 }
 public function destroy(LearnerIndependentStudyEffectivenessReviews $record): RedirectResponse { $record->delete(); return redirect()->route('learner-independent-study-effectiveness-reviews.index')->with('success','Record deleted.'); }
}
