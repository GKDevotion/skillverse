<?php
namespace App\Http\Controllers;
use App\Models\LearningSessionAppliedUnderstandingReviews;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;
class LearningSessionAppliedUnderstandingReviewsController extends Controller {
 public function index(): View { $records=LearningSessionAppliedUnderstandingReviews::latest()->paginate(15); return view('modules.learning_session_applied_understanding_reviews.index',compact('records')); }
 public function create(): View { return view('modules.learning_session_applied_understanding_reviews.create'); }
 public function store(Request $request): RedirectResponse {
  $data=$request->validate(['title'=>['nullable','string','max:180'],'review_notes'=>['nullable','string'],'rating'=>['nullable','integer','between:1,5'],'status'=>['required','in:pending,in_progress,completed']]);
  $data['user_id']=$request->user()?->id; LearningSessionAppliedUnderstandingReviews::create($data);
  return redirect()->route('learning-session-applied-understanding-reviews.index')->with('success','Record created.');
 }
 public function show(LearningSessionAppliedUnderstandingReviews $record): View { return view('modules.learning_session_applied_understanding_reviews.show',compact('record')); }
 public function edit(LearningSessionAppliedUnderstandingReviews $record): View { return view('modules.learning_session_applied_understanding_reviews.edit',compact('record')); }
 public function update(Request $request,LearningSessionAppliedUnderstandingReviews $record): RedirectResponse {
  $data=$request->validate(['title'=>['nullable','string','max:180'],'review_notes'=>['nullable','string'],'rating'=>['nullable','integer','between:1,5'],'status'=>['required','in:pending,in_progress,completed']]);
  $record->update($data); return redirect()->route('learning-session-applied-understanding-reviews.index')->with('success','Record updated.');
 }
 public function destroy(LearningSessionAppliedUnderstandingReviews $record): RedirectResponse { $record->delete(); return redirect()->route('learning-session-applied-understanding-reviews.index')->with('success','Record deleted.'); }
}
