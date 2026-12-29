<?php
namespace App\Http\Controllers;
use App\Models\LearningActivitySkillTransferAssessments;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;
class LearningActivitySkillTransferAssessmentsController extends Controller {
 public function index(): View { $records=LearningActivitySkillTransferAssessments::latest()->paginate(15); return view('modules.learning_activity_skill_transfer_assessments.index',compact('records')); }
 public function create(): View { return view('modules.learning_activity_skill_transfer_assessments.create'); }
 public function store(Request $request): RedirectResponse {
  $data=$request->validate(['title'=>['nullable','string','max:180'],'review_notes'=>['nullable','string'],'rating'=>['nullable','integer','between:1,5'],'status'=>['required','in:pending,in_progress,completed']]);
  $data['user_id']=$request->user()?->id; LearningActivitySkillTransferAssessments::create($data);
  return redirect()->route('learning-activity-skill-transfer-assessments.index')->with('success','Record created.');
 }
 public function show(LearningActivitySkillTransferAssessments $record): View { return view('modules.learning_activity_skill_transfer_assessments.show',compact('record')); }
 public function edit(LearningActivitySkillTransferAssessments $record): View { return view('modules.learning_activity_skill_transfer_assessments.edit',compact('record')); }
 public function update(Request $request,LearningActivitySkillTransferAssessments $record): RedirectResponse {
  $data=$request->validate(['title'=>['nullable','string','max:180'],'review_notes'=>['nullable','string'],'rating'=>['nullable','integer','between:1,5'],'status'=>['required','in:pending,in_progress,completed']]);
  $record->update($data); return redirect()->route('learning-activity-skill-transfer-assessments.index')->with('success','Record updated.');
 }
 public function destroy(LearningActivitySkillTransferAssessments $record): RedirectResponse { $record->delete(); return redirect()->route('learning-activity-skill-transfer-assessments.index')->with('success','Record deleted.'); }
}
