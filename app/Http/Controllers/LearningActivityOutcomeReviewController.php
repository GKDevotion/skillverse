<?php
namespace App\Http\Controllers;
use App\Models\LearningActivityOutcomeReview;
use Illuminate\Http\Request;
class LearningActivityOutcomeReviewController extends Controller {
 public function index() { $records=LearningActivityOutcomeReview::ownedBy(auth()->id())->latest()->paginate(15); return view('modules.learning_activity_outcome_reviews.index',compact('records')); }
 public function create() { return view('modules.learning_activity_outcome_reviews.create'); }
 public function store(Request $request) {
  $data=$request->validate(['title'=>['required','string','max:180'],'reference_code'=>['nullable','string','max:80'],'status'=>['required','in:pending,in_progress,completed,on_hold'],'due_date'=>['nullable','date'],'notes'=>['nullable','string','max:5000']]);
  LearningActivityOutcomeReview::create($data+['user_id'=>$request->user()->id]);
  return redirect()->route('sv.p514.index')->with('success','Record created successfully.');
 }
 public function edit(LearningActivityOutcomeReview $record) { abort_unless($record->user_id===auth()->id(),403); return view('modules.learning_activity_outcome_reviews.edit',compact('record')); }
 public function update(Request $request,LearningActivityOutcomeReview $record) {
  abort_unless($record->user_id===auth()->id(),403);
  $data=$request->validate(['title'=>['required','string','max:180'],'reference_code'=>['nullable','string','max:80'],'status'=>['required','in:pending,in_progress,completed,on_hold'],'due_date'=>['nullable','date'],'notes'=>['nullable','string','max:5000']]);
  $record->update($data); return redirect()->route('sv.p514.index')->with('success','Record updated successfully.');
 }
 public function destroy(LearningActivityOutcomeReview $record) { abort_unless($record->user_id===auth()->id(),403); $record->delete(); return redirect()->route('sv.p514.index')->with('success','Record deleted successfully.'); }
}
