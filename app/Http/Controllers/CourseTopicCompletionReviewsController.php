<?php
namespace App\Http\Controllers;
use App\Models\CourseTopicCompletionReviews;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
class CourseTopicCompletionReviewsController extends Controller {
 public function index() { $records=CourseTopicCompletionReviews::where('user_id',Auth::id())->latest()->paginate(15); return view('modules.course_topic_completion_reviews.index',compact('records')); }
 public function create() { return view('modules.course_topic_completion_reviews.create'); }
 public function store(Request $request) { $data=$this->validated($request); $data['user_id']=Auth::id(); CourseTopicCompletionReviews::create($data); return redirect()->route('sv.p563.index')->with('success','Record created successfully.'); }
 public function show(CourseTopicCompletionReviews $record) { $this->owner($record); return view('modules.course_topic_completion_reviews.show',compact('record')); }
 public function edit(CourseTopicCompletionReviews $record) { $this->owner($record); return view('modules.course_topic_completion_reviews.edit',compact('record')); }
 public function update(Request $request,CourseTopicCompletionReviews $record) { $this->owner($record); $record->update($this->validated($request)); return redirect()->route('sv.p563.index')->with('success','Record updated successfully.'); }
 public function destroy(CourseTopicCompletionReviews $record) { $this->owner($record); $record->delete(); return redirect()->route('sv.p563.index')->with('success','Record deleted successfully.'); }
 private function owner(CourseTopicCompletionReviews $record): void { abort_unless((int)$record->user_id===(int)Auth::id(),403); }
 private function validated(Request $request): array { return $request->validate(['title'=>['required','string','max:180'],'reference'=>['nullable','string','max:100'],'status'=>['required','in:draft,in_progress,completed,on_hold'],'due_date'=>['nullable','date'],'notes'=>['nullable','string','max:5000']]); }
}
