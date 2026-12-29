<?php
namespace App\Http\Controllers;
use App\Models\LearnerPracticeImprovementProgressReviews;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
class LearnerPracticeImprovementProgressReviewsController extends Controller {
 public function index(): View { $records=LearnerPracticeImprovementProgressReviews::latest()->paginate(15); return view('modules.learner_practice_improvement_progress_reviews.index',compact('records')); }
 public function create(): View { return view('modules.learner_practice_improvement_progress_reviews.create'); }
 public function store(Request $request): RedirectResponse {
  $data=$request->validate(['title'=>['nullable','string','max:180'],'review_notes'=>['nullable','string'],'rating'=>['nullable','integer','between:1,5'],'status'=>['required','string','in:pending,in_progress,completed']]);
  $data['user_id']=$request->user()?->id; LearnerPracticeImprovementProgressReviews::create($data);
  return redirect()->route('learner-practice-improvement-progress-reviews.index')->with('success','Record created successfully.');
 }
 public function show(LearnerPracticeImprovementProgressReviews $record): View { return view('modules.learner_practice_improvement_progress_reviews.show',compact('record')); }
 public function edit(LearnerPracticeImprovementProgressReviews $record): View { return view('modules.learner_practice_improvement_progress_reviews.edit',compact('record')); }
 public function update(Request $request,LearnerPracticeImprovementProgressReviews $record): RedirectResponse {
  $data=$request->validate(['title'=>['nullable','string','max:180'],'review_notes'=>['nullable','string'],'rating'=>['nullable','integer','between:1,5'],'status'=>['required','string','in:pending,in_progress,completed']]);
  $record->update($data); return redirect()->route('learner-practice-improvement-progress-reviews.index')->with('success','Record updated successfully.');
 }
 public function destroy(LearnerPracticeImprovementProgressReviews $record): RedirectResponse { $record->delete(); return redirect()->route('learner-practice-improvement-progress-reviews.index')->with('success','Record deleted successfully.'); }
}
