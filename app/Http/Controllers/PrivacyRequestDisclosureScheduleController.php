<?php
namespace App\Http\Controllers;
use App\Models\PrivacyRequestDisclosureSchedule;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
class PrivacyRequestDisclosureScheduleController extends Controller {
 public function index() { $records=PrivacyRequestDisclosureSchedule::where('user_id',auth()->id())->latest()->paginate(15); return view('privacy-request-disclosure-schedules.index',compact('records')); }
 public function create() { return view('privacy-request-disclosure-schedules.form',['record'=>new PrivacyRequestDisclosureSchedule()]); }
 public function store(Request $request) { $data=$this->validated($request); $data['user_id']=auth()->id(); $record=PrivacyRequestDisclosureSchedule::create($data); return redirect()->route('privacy.request.disclosure.schedules.show',$record)->with('success','Record created successfully.'); }
 public function show(PrivacyRequestDisclosureSchedule $record) { $this->authorizeOwner($record); return view('privacy-request-disclosure-schedules.show',compact('record')); }
 public function edit(PrivacyRequestDisclosureSchedule $record) { $this->authorizeOwner($record); return view('privacy-request-disclosure-schedules.form',compact('record')); }
 public function update(Request $request,PrivacyRequestDisclosureSchedule $record) { $this->authorizeOwner($record); $record->update($this->validated($request)); return redirect()->route('privacy.request.disclosure.schedules.show',$record)->with('success','Record updated successfully.'); }
 public function destroy(PrivacyRequestDisclosureSchedule $record) { $this->authorizeOwner($record); $record->delete(); return redirect()->route('privacy.request.disclosure.schedules.index')->with('success','Record deleted successfully.'); }
 private function validated(Request $request): array { return $request->validate(['title'=>['required','string','max:180'],'reference_code'=>['nullable','string','max:80'],'status'=>['required',Rule::in(['draft','in_progress','completed','on_hold'])],'due_date'=>['nullable','date'],'notes'=>['nullable','string','max:5000']]); }
 private function authorizeOwner(PrivacyRequestDisclosureSchedule $record): void { abort_unless((int)$record->user_id===(int)auth()->id(),404); }
}
