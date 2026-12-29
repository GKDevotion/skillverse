<?php
namespace App\Http\Controllers;
use App\Models\LearningSupportResponseReviews;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
class LearningSupportResponseReviewsController extends Controller {
 public function index() { $records=LearningSupportResponseReviews::where('user_id',Auth::id())->latest()->paginate(15); return view('modules.learning_support_response_reviews.index',compact('records')); }
 public function create() { return view('modules.learning_support_response_reviews.create'); }
 public function store(Request $request) { $data=$this->validated($request); $data['user_id']=Auth::id(); LearningSupportResponseReviews::create($data); return redirect()->route('sv.p554.index')->with('success','Record created successfully.'); }
 public function show(LearningSupportResponseReviews $record) { $this->owner($record); return view('modules.learning_support_response_reviews.show',compact('record')); }
 public function edit(LearningSupportResponseReviews $record) { $this->owner($record); return view('modules.learning_support_response_reviews.edit',compact('record')); }
 public function update(Request $request,LearningSupportResponseReviews $record) { $this->owner($record); $record->update($this->validated($request)); return redirect()->route('sv.p554.index')->with('success','Record updated successfully.'); }
 public function destroy(LearningSupportResponseReviews $record) { $this->owner($record); $record->delete(); return redirect()->route('sv.p554.index')->with('success','Record deleted successfully.'); }
 private function owner(LearningSupportResponseReviews $record): void { abort_unless((int)$record->user_id===(int)Auth::id(),403); }
 private function validated(Request $request): array { return $request->validate(['title'=>['required','string','max:180'],'reference'=>['nullable','string','max:100'],'status'=>['required','in:draft,in_progress,completed,on_hold'],'due_date'=>['nullable','date'],'notes'=>['nullable','string','max:5000']]); }
}
