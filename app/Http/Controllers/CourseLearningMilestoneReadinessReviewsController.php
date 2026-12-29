<?php
namespace App\Http\Controllers;
use App\Models\CourseLearningMilestoneReadinessReviews;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;
class CourseLearningMilestoneReadinessReviewsController extends Controller {
 public function index(): View { $records=CourseLearningMilestoneReadinessReviews::latest()->paginate(15); return view('modules.course_learning_milestone_readiness_reviews.index',compact('records')); }
 public function create(): View { return view('modules.course_learning_milestone_readiness_reviews.create'); }
 public function store(Request $request): RedirectResponse {
  $data=$request->validate(['title'=>['nullable','string','max:180'],'review_notes'=>['nullable','string'],'rating'=>['nullable','integer','between:1,5'],'status'=>['required','in:pending,in_progress,completed']]);
  $data['user_id']=$request->user()?->id; CourseLearningMilestoneReadinessReviews::create($data);
  return redirect()->route('course-learning-milestone-readiness-reviews.index')->with('success','Record created.');
 }
 public function show(CourseLearningMilestoneReadinessReviews $record): View { return view('modules.course_learning_milestone_readiness_reviews.show',compact('record')); }
 public function edit(CourseLearningMilestoneReadinessReviews $record): View { return view('modules.course_learning_milestone_readiness_reviews.edit',compact('record')); }
 public function update(Request $request,CourseLearningMilestoneReadinessReviews $record): RedirectResponse {
  $data=$request->validate(['title'=>['nullable','string','max:180'],'review_notes'=>['nullable','string'],'rating'=>['nullable','integer','between:1,5'],'status'=>['required','in:pending,in_progress,completed']]);
  $record->update($data); return redirect()->route('course-learning-milestone-readiness-reviews.index')->with('success','Record updated.');
 }
 public function destroy(CourseLearningMilestoneReadinessReviews $record): RedirectResponse { $record->delete(); return redirect()->route('course-learning-milestone-readiness-reviews.index')->with('success','Record deleted.'); }
}
