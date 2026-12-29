<?php
namespace App\Http\Controllers;
use App\Models\CourseModuleCompetencyProgressAssessments;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;
class CourseModuleCompetencyProgressAssessmentsController extends Controller {
 public function index(): View { $records=CourseModuleCompetencyProgressAssessments::latest()->paginate(15); return view('modules.course_module_competency_progress_assessments.index',compact('records')); }
 public function create(): View { return view('modules.course_module_competency_progress_assessments.create'); }
 public function store(Request $request): RedirectResponse {
  $data=$request->validate(['title'=>['nullable','string','max:180'],'review_notes'=>['nullable','string'],'rating'=>['nullable','integer','between:1,5'],'status'=>['required','in:pending,in_progress,completed']]);
  $data['user_id']=$request->user()?->id; CourseModuleCompetencyProgressAssessments::create($data);
  return redirect()->route('course-module-competency-progress-assessments.index')->with('success','Record created.');
 }
 public function show(CourseModuleCompetencyProgressAssessments $record): View { return view('modules.course_module_competency_progress_assessments.show',compact('record')); }
 public function edit(CourseModuleCompetencyProgressAssessments $record): View { return view('modules.course_module_competency_progress_assessments.edit',compact('record')); }
 public function update(Request $request,CourseModuleCompetencyProgressAssessments $record): RedirectResponse {
  $data=$request->validate(['title'=>['nullable','string','max:180'],'review_notes'=>['nullable','string'],'rating'=>['nullable','integer','between:1,5'],'status'=>['required','in:pending,in_progress,completed']]);
  $record->update($data); return redirect()->route('course-module-competency-progress-assessments.index')->with('success','Record updated.');
 }
 public function destroy(CourseModuleCompetencyProgressAssessments $record): RedirectResponse { $record->delete(); return redirect()->route('course-module-competency-progress-assessments.index')->with('success','Record deleted.'); }
}
