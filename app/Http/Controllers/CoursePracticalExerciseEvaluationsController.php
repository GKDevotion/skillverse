<?php
namespace App\Http\Controllers;
use App\Models\CoursePracticalExerciseEvaluations;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
class CoursePracticalExerciseEvaluationsController extends Controller {
 public function index() { $records=CoursePracticalExerciseEvaluations::where('user_id',Auth::id())->latest()->paginate(15); return view('modules.course_practical_exercise_evaluations.index',compact('records')); }
 public function create() { return view('modules.course_practical_exercise_evaluations.create'); }
 public function store(Request $request) { $data=$this->validated($request); $data['user_id']=Auth::id(); CoursePracticalExerciseEvaluations::create($data); return redirect()->route('sv.p547.index')->with('success','Record created successfully.'); }
 public function show(CoursePracticalExerciseEvaluations $record) { $this->owner($record); return view('modules.course_practical_exercise_evaluations.show',compact('record')); }
 public function edit(CoursePracticalExerciseEvaluations $record) { $this->owner($record); return view('modules.course_practical_exercise_evaluations.edit',compact('record')); }
 public function update(Request $request,CoursePracticalExerciseEvaluations $record) { $this->owner($record); $record->update($this->validated($request)); return redirect()->route('sv.p547.index')->with('success','Record updated successfully.'); }
 public function destroy(CoursePracticalExerciseEvaluations $record) { $this->owner($record); $record->delete(); return redirect()->route('sv.p547.index')->with('success','Record deleted successfully.'); }
 private function owner(CoursePracticalExerciseEvaluations $record): void { abort_unless((int)$record->user_id===(int)Auth::id(),403); }
 private function validated(Request $request): array { return $request->validate(['title'=>['required','string','max:180'],'reference'=>['nullable','string','max:100'],'status'=>['required','in:draft,in_progress,completed,on_hold'],'due_date'=>['nullable','date'],'notes'=>['nullable','string','max:5000']]); }
}
