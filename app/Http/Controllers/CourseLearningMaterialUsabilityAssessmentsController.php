<?php
namespace App\Http\Controllers;
use App\Models\CourseLearningMaterialUsabilityAssessments;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
class CourseLearningMaterialUsabilityAssessmentsController extends Controller {
 public function index(): View { $records=CourseLearningMaterialUsabilityAssessments::latest()->paginate(15); return view('modules.course_learning_material_usability_assessments.index',compact('records')); }
 public function create(): View { return view('modules.course_learning_material_usability_assessments.create'); }
 public function store(Request $request): RedirectResponse {
  $data=$request->validate(['title'=>['nullable','string','max:180'],'review_notes'=>['nullable','string'],'rating'=>['nullable','integer','between:1,5'],'status'=>['required','string','in:pending,in_progress,completed']]);
  $data['user_id']=$request->user()?->id; CourseLearningMaterialUsabilityAssessments::create($data);
  return redirect()->route('course-learning-material-usability-assessments.index')->with('success','Record created successfully.');
 }
 public function show(CourseLearningMaterialUsabilityAssessments $record): View { return view('modules.course_learning_material_usability_assessments.show',compact('record')); }
 public function edit(CourseLearningMaterialUsabilityAssessments $record): View { return view('modules.course_learning_material_usability_assessments.edit',compact('record')); }
 public function update(Request $request,CourseLearningMaterialUsabilityAssessments $record): RedirectResponse {
  $data=$request->validate(['title'=>['nullable','string','max:180'],'review_notes'=>['nullable','string'],'rating'=>['nullable','integer','between:1,5'],'status'=>['required','string','in:pending,in_progress,completed']]);
  $record->update($data); return redirect()->route('course-learning-material-usability-assessments.index')->with('success','Record updated successfully.');
 }
 public function destroy(CourseLearningMaterialUsabilityAssessments $record): RedirectResponse { $record->delete(); return redirect()->route('course-learning-material-usability-assessments.index')->with('success','Record deleted successfully.'); }
}
