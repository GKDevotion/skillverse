<?php
namespace App\Http\Controllers;
use App\Models\CourseLearningResourceAccessibilityAssessments;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
class CourseLearningResourceAccessibilityAssessmentsController extends Controller {
 public function index(): View { $records=CourseLearningResourceAccessibilityAssessments::latest()->paginate(15); return view('modules.course_learning_resource_accessibility_assessments.index',compact('records')); }
 public function create(): View { return view('modules.course_learning_resource_accessibility_assessments.create'); }
 public function store(Request $request): RedirectResponse {
  $data=$request->validate(['title'=>['nullable','string','max:180'],'review_notes'=>['nullable','string'],'rating'=>['nullable','integer','between:1,5'],'status'=>['required','string','in:pending,in_progress,completed']]);
  $data['user_id']=$request->user()?->id; CourseLearningResourceAccessibilityAssessments::create($data);
  return redirect()->route('course-learning-resource-accessibility-assessments.index')->with('success','Record created successfully.');
 }
 public function show(CourseLearningResourceAccessibilityAssessments $record): View { return view('modules.course_learning_resource_accessibility_assessments.show',compact('record')); }
 public function edit(CourseLearningResourceAccessibilityAssessments $record): View { return view('modules.course_learning_resource_accessibility_assessments.edit',compact('record')); }
 public function update(Request $request,CourseLearningResourceAccessibilityAssessments $record): RedirectResponse {
  $data=$request->validate(['title'=>['nullable','string','max:180'],'review_notes'=>['nullable','string'],'rating'=>['nullable','integer','between:1,5'],'status'=>['required','string','in:pending,in_progress,completed']]);
  $record->update($data); return redirect()->route('course-learning-resource-accessibility-assessments.index')->with('success','Record updated successfully.');
 }
 public function destroy(CourseLearningResourceAccessibilityAssessments $record): RedirectResponse { $record->delete(); return redirect()->route('course-learning-resource-accessibility-assessments.index')->with('success','Record deleted successfully.'); }
}
