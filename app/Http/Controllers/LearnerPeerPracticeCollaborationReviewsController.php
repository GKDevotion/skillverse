<?php
namespace App\Http\Controllers;
use App\Models\LearnerPeerPracticeCollaborationReviews;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;
class LearnerPeerPracticeCollaborationReviewsController extends Controller {
 public function index(): View { $records=LearnerPeerPracticeCollaborationReviews::latest()->paginate(15); return view('modules.learner_peer_practice_collaboration_reviews.index',compact('records')); }
 public function create(): View { return view('modules.learner_peer_practice_collaboration_reviews.create'); }
 public function store(Request $request): RedirectResponse {
  $data=$request->validate(['title'=>['nullable','string','max:180'],'review_notes'=>['nullable','string'],'rating'=>['nullable','integer','between:1,5'],'status'=>['required','in:pending,in_progress,completed']]);
  $data['user_id']=$request->user()?->id; LearnerPeerPracticeCollaborationReviews::create($data);
  return redirect()->route('learner-peer-practice-collaboration-reviews.index')->with('success','Record created.');
 }
 public function show(LearnerPeerPracticeCollaborationReviews $record): View { return view('modules.learner_peer_practice_collaboration_reviews.show',compact('record')); }
 public function edit(LearnerPeerPracticeCollaborationReviews $record): View { return view('modules.learner_peer_practice_collaboration_reviews.edit',compact('record')); }
 public function update(Request $request,LearnerPeerPracticeCollaborationReviews $record): RedirectResponse {
  $data=$request->validate(['title'=>['nullable','string','max:180'],'review_notes'=>['nullable','string'],'rating'=>['nullable','integer','between:1,5'],'status'=>['required','in:pending,in_progress,completed']]);
  $record->update($data); return redirect()->route('learner-peer-practice-collaboration-reviews.index')->with('success','Record updated.');
 }
 public function destroy(LearnerPeerPracticeCollaborationReviews $record): RedirectResponse { $record->delete(); return redirect()->route('learner-peer-practice-collaboration-reviews.index')->with('success','Record deleted.'); }
}
