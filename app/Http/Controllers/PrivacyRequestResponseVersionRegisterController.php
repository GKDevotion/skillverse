<?php
namespace App\Http\Controllers;
use App\Models\PrivacyRequestResponseVersionRegister;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
class PrivacyRequestResponseVersionRegisterController extends Controller {
 public function index() { $records=PrivacyRequestResponseVersionRegister::where('user_id',auth()->id())->latest()->paginate(15); return view('privacy-request-response-version-registers.index',compact('records')); }
 public function create() { return view('privacy-request-response-version-registers.form',['record'=>new PrivacyRequestResponseVersionRegister()]); }
 public function store(Request $request) { $data=$this->validated($request); $data['user_id']=auth()->id(); $record=PrivacyRequestResponseVersionRegister::create($data); return redirect()->route('privacy.request.response.version.registers.show',$record)->with('success','Record created successfully.'); }
 public function show(PrivacyRequestResponseVersionRegister $record) { $this->authorizeOwner($record); return view('privacy-request-response-version-registers.show',compact('record')); }
 public function edit(PrivacyRequestResponseVersionRegister $record) { $this->authorizeOwner($record); return view('privacy-request-response-version-registers.form',compact('record')); }
 public function update(Request $request,PrivacyRequestResponseVersionRegister $record) { $this->authorizeOwner($record); $record->update($this->validated($request)); return redirect()->route('privacy.request.response.version.registers.show',$record)->with('success','Record updated successfully.'); }
 public function destroy(PrivacyRequestResponseVersionRegister $record) { $this->authorizeOwner($record); $record->delete(); return redirect()->route('privacy.request.response.version.registers.index')->with('success','Record deleted successfully.'); }
 private function validated(Request $request): array { return $request->validate(['title'=>['required','string','max:180'],'reference_code'=>['nullable','string','max:80'],'status'=>['required',Rule::in(['draft','in_progress','completed','on_hold'])],'due_date'=>['nullable','date'],'notes'=>['nullable','string','max:5000']]); }
 private function authorizeOwner(PrivacyRequestResponseVersionRegister $record): void { abort_unless((int)$record->user_id===(int)auth()->id(),404); }
}
