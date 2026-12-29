<?php
namespace App\Http\Controllers;
use App\Models\LearningSupportEffectivenessAssessments;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
class LearningSupportEffectivenessAssessmentsController extends Controller {
 public function index() { $records=LearningSupportEffectivenessAssessments::where('user_id',Auth::id())->latest()->paginate(15); return view('modules.learning_support_effectiveness_assessments.index',compact('records')); }
 public function create() { return view('modules.learning_support_effectiveness_assessments.create'); }
 public function store(Request $request) { $data=$this->validated($request); $data['user_id']=Auth::id(); LearningSupportEffectivenessAssessments::create($data); return redirect()->route('sv.p564.index')->with('success','Record created successfully.'); }
 public function show(LearningSupportEffectivenessAssessments $record) { $this->owner($record); return view('modules.learning_support_effectiveness_assessments.show',compact('record')); }
 public function edit(LearningSupportEffectivenessAssessments $record) { $this->owner($record); return view('modules.learning_support_effectiveness_assessments.edit',compact('record')); }
 public function update(Request $request,LearningSupportEffectivenessAssessments $record) { $this->owner($record); $record->update($this->validated($request)); return redirect()->route('sv.p564.index')->with('success','Record updated successfully.'); }
 public function destroy(LearningSupportEffectivenessAssessments $record) { $this->owner($record); $record->delete(); return redirect()->route('sv.p564.index')->with('success','Record deleted successfully.'); }
 private function owner(LearningSupportEffectivenessAssessments $record): void { abort_unless((int)$record->user_id===(int)Auth::id(),403); }
 private function validated(Request $request): array { return $request->validate(['title'=>['required','string','max:180'],'reference'=>['nullable','string','max:100'],'status'=>['required','in:draft,in_progress,completed,on_hold'],'due_date'=>['nullable','date'],'notes'=>['nullable','string','max:5000']]); }
}
