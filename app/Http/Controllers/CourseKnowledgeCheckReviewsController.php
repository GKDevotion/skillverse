<?php
namespace App\Http\Controllers;
use App\Models\CourseKnowledgeCheckReviews;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
class CourseKnowledgeCheckReviewsController extends Controller {
 public function index() { $records=CourseKnowledgeCheckReviews::where('user_id',Auth::id())->latest()->paginate(15); return view('modules.course_knowledge_check_reviews.index',compact('records')); }
 public function create() { return view('modules.course_knowledge_check_reviews.create'); }
 public function store(Request $request) { $data=$this->validated($request); $data['user_id']=Auth::id(); CourseKnowledgeCheckReviews::create($data); return redirect()->route('sv.p560.index')->with('success','Record created successfully.'); }
 public function show(CourseKnowledgeCheckReviews $record) { $this->owner($record); return view('modules.course_knowledge_check_reviews.show',compact('record')); }
 public function edit(CourseKnowledgeCheckReviews $record) { $this->owner($record); return view('modules.course_knowledge_check_reviews.edit',compact('record')); }
 public function update(Request $request,CourseKnowledgeCheckReviews $record) { $this->owner($record); $record->update($this->validated($request)); return redirect()->route('sv.p560.index')->with('success','Record updated successfully.'); }
 public function destroy(CourseKnowledgeCheckReviews $record) { $this->owner($record); $record->delete(); return redirect()->route('sv.p560.index')->with('success','Record deleted successfully.'); }
 private function owner(CourseKnowledgeCheckReviews $record): void { abort_unless((int)$record->user_id===(int)Auth::id(),403); }
 private function validated(Request $request): array { return $request->validate(['title'=>['required','string','max:180'],'reference'=>['nullable','string','max:100'],'status'=>['required','in:draft,in_progress,completed,on_hold'],'due_date'=>['nullable','date'],'notes'=>['nullable','string','max:5000']]); }
}
