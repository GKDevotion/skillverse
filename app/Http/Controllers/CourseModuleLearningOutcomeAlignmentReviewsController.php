<?php
namespace App\Http\Controllers;
use App\Models\CourseModuleLearningOutcomeAlignmentReviews;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
class CourseModuleLearningOutcomeAlignmentReviewsController extends Controller {
 public function index(): View { $records=CourseModuleLearningOutcomeAlignmentReviews::latest()->paginate(15); return view('modules.course_module_learning_outcome_alignment_reviews.index',compact('records')); }
 public function create(): View { return view('modules.course_module_learning_outcome_alignment_reviews.create'); }
 public function store(Request $request): RedirectResponse {
  $data=$request->validate(['title'=>['nullable','string','max:180'],'review_notes'=>['nullable','string'],'rating'=>['nullable','integer','between:1,5'],'status'=>['required','string','in:pending,in_progress,completed']]);
  $data['user_id']=$request->user()?->id; CourseModuleLearningOutcomeAlignmentReviews::create($data);
  return redirect()->route('course-module-learning-outcome-alignment-reviews.index')->with('success','Record created successfully.');
 }
 public function show(CourseModuleLearningOutcomeAlignmentReviews $record): View { return view('modules.course_module_learning_outcome_alignment_reviews.show',compact('record')); }
 public function edit(CourseModuleLearningOutcomeAlignmentReviews $record): View { return view('modules.course_module_learning_outcome_alignment_reviews.edit',compact('record')); }
 public function update(Request $request,CourseModuleLearningOutcomeAlignmentReviews $record): RedirectResponse {
  $data=$request->validate(['title'=>['nullable','string','max:180'],'review_notes'=>['nullable','string'],'rating'=>['nullable','integer','between:1,5'],'status'=>['required','string','in:pending,in_progress,completed']]);
  $record->update($data); return redirect()->route('course-module-learning-outcome-alignment-reviews.index')->with('success','Record updated successfully.');
 }
 public function destroy(CourseModuleLearningOutcomeAlignmentReviews $record): RedirectResponse { $record->delete(); return redirect()->route('course-module-learning-outcome-alignment-reviews.index')->with('success','Record deleted successfully.'); }
}
