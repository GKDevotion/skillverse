<?php
namespace App\Http\Controllers;
use App\Models\LearningResourceApplicationConfidenceReviews;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;
class LearningResourceApplicationConfidenceReviewsController extends Controller {
 public function index(): View { $records=LearningResourceApplicationConfidenceReviews::latest()->paginate(15); return view('modules.learning_resource_application_confidence_reviews.index',compact('records')); }
 public function create(): View { return view('modules.learning_resource_application_confidence_reviews.create'); }
 public function store(Request $request): RedirectResponse {
  $data=$request->validate(['title'=>['nullable','string','max:180'],'review_notes'=>['nullable','string'],'rating'=>['nullable','integer','between:1,5'],'status'=>['required','in:pending,in_progress,completed']]);
  $data['user_id']=$request->user()?->id; LearningResourceApplicationConfidenceReviews::create($data);
  return redirect()->route('learning-resource-application-confidence-reviews.index')->with('success','Record created.');
 }
 public function show(LearningResourceApplicationConfidenceReviews $record): View { return view('modules.learning_resource_application_confidence_reviews.show',compact('record')); }
 public function edit(LearningResourceApplicationConfidenceReviews $record): View { return view('modules.learning_resource_application_confidence_reviews.edit',compact('record')); }
 public function update(Request $request,LearningResourceApplicationConfidenceReviews $record): RedirectResponse {
  $data=$request->validate(['title'=>['nullable','string','max:180'],'review_notes'=>['nullable','string'],'rating'=>['nullable','integer','between:1,5'],'status'=>['required','in:pending,in_progress,completed']]);
  $record->update($data); return redirect()->route('learning-resource-application-confidence-reviews.index')->with('success','Record updated.');
 }
 public function destroy(LearningResourceApplicationConfidenceReviews $record): RedirectResponse { $record->delete(); return redirect()->route('learning-resource-application-confidence-reviews.index')->with('success','Record deleted.'); }
}
