<?php
namespace App\Http\Controllers;
use App\Models\LearnerKnowledgeReflectionDepthReviews;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;
class LearnerKnowledgeReflectionDepthReviewsController extends Controller {
 public function index(): View { $records=LearnerKnowledgeReflectionDepthReviews::latest()->paginate(15); return view('modules.learner_knowledge_reflection_depth_reviews.index',compact('records')); }
 public function create(): View { return view('modules.learner_knowledge_reflection_depth_reviews.create'); }
 public function store(Request $request): RedirectResponse {
  $data=$request->validate(['title'=>['nullable','string','max:180'],'review_notes'=>['nullable','string'],'rating'=>['nullable','integer','between:1,5'],'status'=>['required','in:pending,in_progress,completed']]);
  $data['user_id']=$request->user()?->id; LearnerKnowledgeReflectionDepthReviews::create($data);
  return redirect()->route('learner-knowledge-reflection-depth-reviews.index')->with('success','Record created.');
 }
 public function show(LearnerKnowledgeReflectionDepthReviews $record): View { return view('modules.learner_knowledge_reflection_depth_reviews.show',compact('record')); }
 public function edit(LearnerKnowledgeReflectionDepthReviews $record): View { return view('modules.learner_knowledge_reflection_depth_reviews.edit',compact('record')); }
 public function update(Request $request,LearnerKnowledgeReflectionDepthReviews $record): RedirectResponse {
  $data=$request->validate(['title'=>['nullable','string','max:180'],'review_notes'=>['nullable','string'],'rating'=>['nullable','integer','between:1,5'],'status'=>['required','in:pending,in_progress,completed']]);
  $record->update($data); return redirect()->route('learner-knowledge-reflection-depth-reviews.index')->with('success','Record updated.');
 }
 public function destroy(LearnerKnowledgeReflectionDepthReviews $record): RedirectResponse { $record->delete(); return redirect()->route('learner-knowledge-reflection-depth-reviews.index')->with('success','Record deleted.'); }
}
