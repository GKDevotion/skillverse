<?php
namespace App\Http\Controllers;
use App\Models\PrivacyRequestDeliveryChannelAssessment;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
class PrivacyRequestDeliveryChannelAssessmentController extends Controller {
 public function index() { $records=PrivacyRequestDeliveryChannelAssessment::where('user_id',auth()->id())->latest()->paginate(15); return view('privacy-request-delivery-channel-assessments.index',compact('records')); }
 public function create() { return view('privacy-request-delivery-channel-assessments.form',['record'=>new PrivacyRequestDeliveryChannelAssessment()]); }
 public function store(Request $request) { $data=$this->validated($request); $data['user_id']=auth()->id(); $record=PrivacyRequestDeliveryChannelAssessment::create($data); return redirect()->route('privacy.request.delivery.channel.assessments.show',$record)->with('success','Record created successfully.'); }
 public function show(PrivacyRequestDeliveryChannelAssessment $record) { $this->authorizeOwner($record); return view('privacy-request-delivery-channel-assessments.show',compact('record')); }
 public function edit(PrivacyRequestDeliveryChannelAssessment $record) { $this->authorizeOwner($record); return view('privacy-request-delivery-channel-assessments.form',compact('record')); }
 public function update(Request $request,PrivacyRequestDeliveryChannelAssessment $record) { $this->authorizeOwner($record); $record->update($this->validated($request)); return redirect()->route('privacy.request.delivery.channel.assessments.show',$record)->with('success','Record updated successfully.'); }
 public function destroy(PrivacyRequestDeliveryChannelAssessment $record) { $this->authorizeOwner($record); $record->delete(); return redirect()->route('privacy.request.delivery.channel.assessments.index')->with('success','Record deleted successfully.'); }
 private function validated(Request $request): array { return $request->validate(['title'=>['required','string','max:180'],'reference_code'=>['nullable','string','max:80'],'status'=>['required',Rule::in(['draft','in_progress','completed','on_hold'])],'due_date'=>['nullable','date'],'notes'=>['nullable','string','max:5000']]); }
 private function authorizeOwner(PrivacyRequestDeliveryChannelAssessment $record): void { abort_unless((int)$record->user_id===(int)auth()->id(),404); }
}
