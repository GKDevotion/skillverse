<?php
namespace App\Http\Controllers;
use App\Models\LearningResourceKnowledgeTransferReviews;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
class LearningResourceKnowledgeTransferReviewsController extends Controller {
 public function index(): View { $records=LearningResourceKnowledgeTransferReviews::latest()->paginate(15); return view('modules.learning_resource_knowledge_transfer_reviews.index',compact('records')); }
 public function create(): View { return view('modules.learning_resource_knowledge_transfer_reviews.create'); }
 public function store(Request $request): RedirectResponse {
  $data=$request->validate(['title'=>['nullable','string','max:180'],'review_notes'=>['nullable','string'],'rating'=>['nullable','integer','between:1,5'],'status'=>['required','string','in:pending,in_progress,completed']]);
  $data['user_id']=$request->user()?->id; LearningResourceKnowledgeTransferReviews::create($data);
  return redirect()->route('learning-resource-knowledge-transfer-reviews.index')->with('success','Record created successfully.');
 }
 public function show(LearningResourceKnowledgeTransferReviews $record): View { return view('modules.learning_resource_knowledge_transfer_reviews.show',compact('record')); }
 public function edit(LearningResourceKnowledgeTransferReviews $record): View { return view('modules.learning_resource_knowledge_transfer_reviews.edit',compact('record')); }
 public function update(Request $request,LearningResourceKnowledgeTransferReviews $record): RedirectResponse {
  $data=$request->validate(['title'=>['nullable','string','max:180'],'review_notes'=>['nullable','string'],'rating'=>['nullable','integer','between:1,5'],'status'=>['required','string','in:pending,in_progress,completed']]);
  $record->update($data); return redirect()->route('learning-resource-knowledge-transfer-reviews.index')->with('success','Record updated successfully.');
 }
 public function destroy(LearningResourceKnowledgeTransferReviews $record): RedirectResponse { $record->delete(); return redirect()->route('learning-resource-knowledge-transfer-reviews.index')->with('success','Record deleted successfully.'); }
}
