<?php
namespace App\Http\Controllers;
use App\Models\CourseContentPracticalRelevanceAssessments;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;
class CourseContentPracticalRelevanceAssessmentsController extends Controller {
 public function index(): View { $records=CourseContentPracticalRelevanceAssessments::latest()->paginate(15); return view('modules.course_content_practical_relevance_assessments.index',compact('records')); }
 public function create(): View { return view('modules.course_content_practical_relevance_assessments.create'); }
 public function store(Request $request): RedirectResponse {
  $data=$request->validate(['title'=>['nullable','string','max:180'],'review_notes'=>['nullable','string'],'rating'=>['nullable','integer','between:1,5'],'status'=>['required','in:pending,in_progress,completed']]);
  $data['user_id']=$request->user()?->id; CourseContentPracticalRelevanceAssessments::create($data);
  return redirect()->route('course-content-practical-relevance-assessments.index')->with('success','Record created.');
 }
 public function show(CourseContentPracticalRelevanceAssessments $record): View { return view('modules.course_content_practical_relevance_assessments.show',compact('record')); }
 public function edit(CourseContentPracticalRelevanceAssessments $record): View { return view('modules.course_content_practical_relevance_assessments.edit',compact('record')); }
 public function update(Request $request,CourseContentPracticalRelevanceAssessments $record): RedirectResponse {
  $data=$request->validate(['title'=>['nullable','string','max:180'],'review_notes'=>['nullable','string'],'rating'=>['nullable','integer','between:1,5'],'status'=>['required','in:pending,in_progress,completed']]);
  $record->update($data); return redirect()->route('course-content-practical-relevance-assessments.index')->with('success','Record updated.');
 }
 public function destroy(CourseContentPracticalRelevanceAssessments $record): RedirectResponse { $record->delete(); return redirect()->route('course-content-practical-relevance-assessments.index')->with('success','Record deleted.'); }
}
