<?php
namespace App\Http\Controllers;
use App\Models\PrivacyRequestQualityDefectRegister;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
class PrivacyRequestQualityDefectRegisterController extends Controller {
 public function index() { $records=PrivacyRequestQualityDefectRegister::where('user_id',auth()->id())->latest()->paginate(15); return view('privacy-request-quality-defect-registers.index',compact('records')); }
 public function create() { return view('privacy-request-quality-defect-registers.form',['record'=>new PrivacyRequestQualityDefectRegister()]); }
 public function store(Request $request) { $data=$this->validated($request); $data['user_id']=auth()->id(); $record=PrivacyRequestQualityDefectRegister::create($data); return redirect()->route('privacy.request.quality.defect.registers.show',$record)->with('success','Record created successfully.'); }
 public function show(PrivacyRequestQualityDefectRegister $record) { $this->authorizeOwner($record); return view('privacy-request-quality-defect-registers.show',compact('record')); }
 public function edit(PrivacyRequestQualityDefectRegister $record) { $this->authorizeOwner($record); return view('privacy-request-quality-defect-registers.form',compact('record')); }
 public function update(Request $request,PrivacyRequestQualityDefectRegister $record) { $this->authorizeOwner($record); $record->update($this->validated($request)); return redirect()->route('privacy.request.quality.defect.registers.show',$record)->with('success','Record updated successfully.'); }
 public function destroy(PrivacyRequestQualityDefectRegister $record) { $this->authorizeOwner($record); $record->delete(); return redirect()->route('privacy.request.quality.defect.registers.index')->with('success','Record deleted successfully.'); }
 private function validated(Request $request): array { return $request->validate(['title'=>['required','string','max:180'],'reference_code'=>['nullable','string','max:80'],'status'=>['required',Rule::in(['draft','in_progress','completed','on_hold'])],'due_date'=>['nullable','date'],'notes'=>['nullable','string','max:5000']]); }
 private function authorizeOwner(PrivacyRequestQualityDefectRegister $record): void { abort_unless((int)$record->user_id===(int)auth()->id(),404); }
}
