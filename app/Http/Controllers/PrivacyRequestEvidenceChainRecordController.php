<?php
namespace App\Http\Controllers;
use App\Models\PrivacyRequestEvidenceChainRecord;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
class PrivacyRequestEvidenceChainRecordController extends Controller {
 public function index() { $records=PrivacyRequestEvidenceChainRecord::where('user_id',auth()->id())->latest()->paginate(15); return view('privacy-request-evidence-chain-records.index',compact('records')); }
 public function create() { return view('privacy-request-evidence-chain-records.form',['record'=>new PrivacyRequestEvidenceChainRecord()]); }
 public function store(Request $request) { $data=$this->validated($request); $data['user_id']=auth()->id(); $record=PrivacyRequestEvidenceChainRecord::create($data); return redirect()->route('privacy.request.evidence.chain.records.show',$record)->with('success','Record created successfully.'); }
 public function show(PrivacyRequestEvidenceChainRecord $record) { $this->authorizeOwner($record); return view('privacy-request-evidence-chain-records.show',compact('record')); }
 public function edit(PrivacyRequestEvidenceChainRecord $record) { $this->authorizeOwner($record); return view('privacy-request-evidence-chain-records.form',compact('record')); }
 public function update(Request $request,PrivacyRequestEvidenceChainRecord $record) { $this->authorizeOwner($record); $record->update($this->validated($request)); return redirect()->route('privacy.request.evidence.chain.records.show',$record)->with('success','Record updated successfully.'); }
 public function destroy(PrivacyRequestEvidenceChainRecord $record) { $this->authorizeOwner($record); $record->delete(); return redirect()->route('privacy.request.evidence.chain.records.index')->with('success','Record deleted successfully.'); }
 private function validated(Request $request): array { return $request->validate(['title'=>['required','string','max:180'],'reference_code'=>['nullable','string','max:80'],'status'=>['required',Rule::in(['draft','in_progress','completed','on_hold'])],'due_date'=>['nullable','date'],'notes'=>['nullable','string','max:5000']]); }
 private function authorizeOwner(PrivacyRequestEvidenceChainRecord $record): void { abort_unless((int)$record->user_id===(int)auth()->id(),404); }
}
