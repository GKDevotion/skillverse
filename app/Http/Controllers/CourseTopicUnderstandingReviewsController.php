<?php
namespace App\Http\Controllers;
use App\Models\CourseTopicUnderstandingReviews;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
class CourseTopicUnderstandingReviewsController extends Controller {
 public function index() { $records=CourseTopicUnderstandingReviews::where('user_id',Auth::id())->latest()->paginate(15); return view('modules.course_topic_understanding_reviews.index',compact('records')); }
 public function create() { return view('modules.course_topic_understanding_reviews.create'); }
 public function store(Request $request) { $data=$this->validated($request); $data['user_id']=Auth::id(); CourseTopicUnderstandingReviews::create($data); return redirect()->route('sv.p553.index')->with('success','Record created successfully.'); }
 public function show(CourseTopicUnderstandingReviews $record) { $this->owner($record); return view('modules.course_topic_understanding_reviews.show',compact('record')); }
 public function edit(CourseTopicUnderstandingReviews $record) { $this->owner($record); return view('modules.course_topic_understanding_reviews.edit',compact('record')); }
 public function update(Request $request,CourseTopicUnderstandingReviews $record) { $this->owner($record); $record->update($this->validated($request)); return redirect()->route('sv.p553.index')->with('success','Record updated successfully.'); }
 public function destroy(CourseTopicUnderstandingReviews $record) { $this->owner($record); $record->delete(); return redirect()->route('sv.p553.index')->with('success','Record deleted successfully.'); }
 private function owner(CourseTopicUnderstandingReviews $record): void { abort_unless((int)$record->user_id===(int)Auth::id(),403); }
 private function validated(Request $request): array { return $request->validate(['title'=>['required','string','max:180'],'reference'=>['nullable','string','max:100'],'status'=>['required','in:draft,in_progress,completed,on_hold'],'due_date'=>['nullable','date'],'notes'=>['nullable','string','max:5000']]); }
}
