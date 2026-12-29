<?php
namespace App\Http\Controllers;
use App\Models\LearnerPracticeCompletionRecords;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
class LearnerPracticeCompletionRecordsController extends Controller {
 public function index() { $records=LearnerPracticeCompletionRecords::where('user_id',Auth::id())->latest()->paginate(15); return view('modules.learner_practice_completion_records.index',compact('records')); }
 public function create() { return view('modules.learner_practice_completion_records.create'); }
 public function store(Request $request) { $data=$this->validated($request); $data['user_id']=Auth::id(); LearnerPracticeCompletionRecords::create($data); return redirect()->route('sv.p552.index')->with('success','Record created successfully.'); }
 public function show(LearnerPracticeCompletionRecords $record) { $this->owner($record); return view('modules.learner_practice_completion_records.show',compact('record')); }
 public function edit(LearnerPracticeCompletionRecords $record) { $this->owner($record); return view('modules.learner_practice_completion_records.edit',compact('record')); }
 public function update(Request $request,LearnerPracticeCompletionRecords $record) { $this->owner($record); $record->update($this->validated($request)); return redirect()->route('sv.p552.index')->with('success','Record updated successfully.'); }
 public function destroy(LearnerPracticeCompletionRecords $record) { $this->owner($record); $record->delete(); return redirect()->route('sv.p552.index')->with('success','Record deleted successfully.'); }
 private function owner(LearnerPracticeCompletionRecords $record): void { abort_unless((int)$record->user_id===(int)Auth::id(),403); }
 private function validated(Request $request): array { return $request->validate(['title'=>['required','string','max:180'],'reference'=>['nullable','string','max:100'],'status'=>['required','in:draft,in_progress,completed,on_hold'],'due_date'=>['nullable','date'],'notes'=>['nullable','string','max:5000']]); }
}
