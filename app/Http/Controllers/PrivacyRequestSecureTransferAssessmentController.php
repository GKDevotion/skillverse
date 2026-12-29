<?php
namespace App\Http\Controllers;
use App\Models\PrivacyRequestSecureTransferAssessment;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
class PrivacyRequestSecureTransferAssessmentController extends Controller {
 public function index() { $records=PrivacyRequestSecureTransferAssessment::where('user_id',auth()->id())->latest()->paginate(15); return view('privacy-request-secure-transfer-assessments.index',compact('records')); }
 public function create() { return view('privacy-request-secure-transfer-assessments.form',['record'=>new PrivacyRequestSecureTransferAssessment()]); }
 public function store(Request $request) { $data=$this->validated($request); $data['user_id']=auth()->id(); $record=PrivacyRequestSecureTransferAssessment::create($data); return redirect()->route('privacy.request.secure.transfer.assessments.show',$record)->with('success','Record created successfully.'); }
 public function show(PrivacyRequestSecureTransferAssessment $record) { $this->authorizeOwner($record); return view('privacy-request-secure-transfer-assessments.show',compact('record')); }
 public function edit(PrivacyRequestSecureTransferAssessment $record) { $this->authorizeOwner($record); return view('privacy-request-secure-transfer-assessments.form',compact('record')); }
 public function update(Request $request,PrivacyRequestSecureTransferAssessment $record) { $this->authorizeOwner($record); $record->update($this->validated($request)); return redirect()->route('privacy.request.secure.transfer.assessments.show',$record)->with('success','Record updated successfully.'); }
 public function destroy(PrivacyRequestSecureTransferAssessment $record) { $this->authorizeOwner($record); $record->delete(); return redirect()->route('privacy.request.secure.transfer.assessments.index')->with('success','Record deleted successfully.'); }
 private function validated(Request $request): array { return $request->validate(['title'=>['required','string','max:180'],'reference_code'=>['nullable','string','max:80'],'status'=>['required',Rule::in(['draft','in_progress','completed','on_hold'])],'due_date'=>['nullable','date'],'notes'=>['nullable','string','max:5000']]); }
 private function authorizeOwner(PrivacyRequestSecureTransferAssessment $record): void { abort_unless((int)$record->user_id===(int)auth()->id(),404); }
}
