<?php
namespace App\Http\Controllers;
use App\Models\LearningContentClarityAssessments;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
class LearningContentClarityAssessmentsController extends Controller {
 public function index() { $records=LearningContentClarityAssessments::where('user_id',Auth::id())->latest()->paginate(15); return view('modules.learning_content_clarity_assessments.index',compact('records')); }
 public function create() { return view('modules.learning_content_clarity_assessments.create'); }
 public function store(Request $request) { $data=$this->validated($request); $data['user_id']=Auth::id(); LearningContentClarityAssessments::create($data); return redirect()->route('sv.p548.index')->with('success','Record created successfully.'); }
 public function show(LearningContentClarityAssessments $record) { $this->owner($record); return view('modules.learning_content_clarity_assessments.show',compact('record')); }
 public function edit(LearningContentClarityAssessments $record) { $this->owner($record); return view('modules.learning_content_clarity_assessments.edit',compact('record')); }
 public function update(Request $request,LearningContentClarityAssessments $record) { $this->owner($record); $record->update($this->validated($request)); return redirect()->route('sv.p548.index')->with('success','Record updated successfully.'); }
 public function destroy(LearningContentClarityAssessments $record) { $this->owner($record); $record->delete(); return redirect()->route('sv.p548.index')->with('success','Record deleted successfully.'); }
 private function owner(LearningContentClarityAssessments $record): void { abort_unless((int)$record->user_id===(int)Auth::id(),403); }
 private function validated(Request $request): array { return $request->validate(['title'=>['required','string','max:180'],'reference'=>['nullable','string','max:100'],'status'=>['required','in:draft,in_progress,completed,on_hold'],'due_date'=>['nullable','date'],'notes'=>['nullable','string','max:5000']]); }
}
