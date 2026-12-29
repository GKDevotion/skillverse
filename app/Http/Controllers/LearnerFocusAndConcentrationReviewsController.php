<?php
namespace App\Http\Controllers;
use App\Models\LearnerFocusAndConcentrationReviews;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
class LearnerFocusAndConcentrationReviewsController extends Controller {
 public function index() { $records=LearnerFocusAndConcentrationReviews::where('user_id',Auth::id())->latest()->paginate(15); return view('modules.learner_focus_concentration_reviews.index',compact('records')); }
 public function create() { return view('modules.learner_focus_concentration_reviews.create'); }
 public function store(Request $request) { $data=$this->validated($request); $data['user_id']=Auth::id(); LearnerFocusAndConcentrationReviews::create($data); return redirect()->route('sv.p556.index')->with('success','Record created successfully.'); }
 public function show(LearnerFocusAndConcentrationReviews $record) { $this->owner($record); return view('modules.learner_focus_concentration_reviews.show',compact('record')); }
 public function edit(LearnerFocusAndConcentrationReviews $record) { $this->owner($record); return view('modules.learner_focus_concentration_reviews.edit',compact('record')); }
 public function update(Request $request,LearnerFocusAndConcentrationReviews $record) { $this->owner($record); $record->update($this->validated($request)); return redirect()->route('sv.p556.index')->with('success','Record updated successfully.'); }
 public function destroy(LearnerFocusAndConcentrationReviews $record) { $this->owner($record); $record->delete(); return redirect()->route('sv.p556.index')->with('success','Record deleted successfully.'); }
 private function owner(LearnerFocusAndConcentrationReviews $record): void { abort_unless((int)$record->user_id===(int)Auth::id(),403); }
 private function validated(Request $request): array { return $request->validate(['title'=>['required','string','max:180'],'reference'=>['nullable','string','max:100'],'status'=>['required','in:draft,in_progress,completed,on_hold'],'due_date'=>['nullable','date'],'notes'=>['nullable','string','max:5000']]); }
}
