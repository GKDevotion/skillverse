<?php
namespace App\Http\Controllers;
use App\Models\LearningResourceImprovementRequest;
use Illuminate\Http\Request;
class LearningResourceImprovementRequestController extends Controller {
 public function index() { $records=LearningResourceImprovementRequest::ownedBy(auth()->id())->latest()->paginate(15); return view('modules.learning_resource_improvement_requests.index',compact('records')); }
 public function create() { return view('modules.learning_resource_improvement_requests.create'); }
 public function store(Request $request) {
  $data=$request->validate(['title'=>['required','string','max:180'],'reference_code'=>['nullable','string','max:80'],'status'=>['required','in:pending,in_progress,completed,on_hold'],'due_date'=>['nullable','date'],'notes'=>['nullable','string','max:5000']]);
  LearningResourceImprovementRequest::create($data+['user_id'=>$request->user()->id]);
  return redirect()->route('sv.p508.index')->with('success','Record created successfully.');
 }
 public function edit(LearningResourceImprovementRequest $record) { abort_unless($record->user_id===auth()->id(),403); return view('modules.learning_resource_improvement_requests.edit',compact('record')); }
 public function update(Request $request,LearningResourceImprovementRequest $record) {
  abort_unless($record->user_id===auth()->id(),403);
  $data=$request->validate(['title'=>['required','string','max:180'],'reference_code'=>['nullable','string','max:80'],'status'=>['required','in:pending,in_progress,completed,on_hold'],'due_date'=>['nullable','date'],'notes'=>['nullable','string','max:5000']]);
  $record->update($data); return redirect()->route('sv.p508.index')->with('success','Record updated successfully.');
 }
 public function destroy(LearningResourceImprovementRequest $record) { abort_unless($record->user_id===auth()->id(),403); $record->delete(); return redirect()->route('sv.p508.index')->with('success','Record deleted successfully.'); }
}
