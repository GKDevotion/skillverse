<?php
namespace App\Http\Controllers;
use App\Models\LearningActivityPracticalSkillConfidenceReviews;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
class LearningActivityPracticalSkillConfidenceReviewsController extends Controller {
 public function index(): View { $records=LearningActivityPracticalSkillConfidenceReviews::latest()->paginate(15); return view('modules.learning_activity_practical_skill_confidence_reviews.index',compact('records')); }
 public function create(): View { return view('modules.learning_activity_practical_skill_confidence_reviews.create'); }
 public function store(Request $request): RedirectResponse {
  $data=$request->validate(['title'=>['nullable','string','max:180'],'review_notes'=>['nullable','string'],'rating'=>['nullable','integer','between:1,5'],'status'=>['required','string','in:pending,in_progress,completed']]);
  $data['user_id']=$request->user()?->id; LearningActivityPracticalSkillConfidenceReviews::create($data);
  return redirect()->route('learning-activity-practical-skill-confidence-reviews.index')->with('success','Record created successfully.');
 }
 public function show(LearningActivityPracticalSkillConfidenceReviews $record): View { return view('modules.learning_activity_practical_skill_confidence_reviews.show',compact('record')); }
 public function edit(LearningActivityPracticalSkillConfidenceReviews $record): View { return view('modules.learning_activity_practical_skill_confidence_reviews.edit',compact('record')); }
 public function update(Request $request,LearningActivityPracticalSkillConfidenceReviews $record): RedirectResponse {
  $data=$request->validate(['title'=>['nullable','string','max:180'],'review_notes'=>['nullable','string'],'rating'=>['nullable','integer','between:1,5'],'status'=>['required','string','in:pending,in_progress,completed']]);
  $record->update($data); return redirect()->route('learning-activity-practical-skill-confidence-reviews.index')->with('success','Record updated successfully.');
 }
 public function destroy(LearningActivityPracticalSkillConfidenceReviews $record): RedirectResponse { $record->delete(); return redirect()->route('learning-activity-practical-skill-confidence-reviews.index')->with('success','Record deleted successfully.'); }
}
