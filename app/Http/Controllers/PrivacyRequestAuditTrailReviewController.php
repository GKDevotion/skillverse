<?php
namespace App\Http\Controllers;
use App\Models\PrivacyRequestAuditTrailReview;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
class PrivacyRequestAuditTrailReviewController extends Controller {
 public function index() { $records=PrivacyRequestAuditTrailReview::where('user_id',auth()->id())->latest()->paginate(15); return view('privacy-request-audit-trail-reviews.index',compact('records')); }
 public function create() { return view('privacy-request-audit-trail-reviews.form',['record'=>new PrivacyRequestAuditTrailReview()]); }
 public function store(Request $request) { $data=$this->validated($request); $data['user_id']=auth()->id(); $record=PrivacyRequestAuditTrailReview::create($data); return redirect()->route('privacy.request.audit.trail.reviews.show',$record)->with('success','Record created successfully.'); }
 public function show(PrivacyRequestAuditTrailReview $record) { $this->authorizeOwner($record); return view('privacy-request-audit-trail-reviews.show',compact('record')); }
 public function edit(PrivacyRequestAuditTrailReview $record) { $this->authorizeOwner($record); return view('privacy-request-audit-trail-reviews.form',compact('record')); }
 public function update(Request $request,PrivacyRequestAuditTrailReview $record) { $this->authorizeOwner($record); $record->update($this->validated($request)); return redirect()->route('privacy.request.audit.trail.reviews.show',$record)->with('success','Record updated successfully.'); }
 public function destroy(PrivacyRequestAuditTrailReview $record) { $this->authorizeOwner($record); $record->delete(); return redirect()->route('privacy.request.audit.trail.reviews.index')->with('success','Record deleted successfully.'); }
 private function validated(Request $request): array { return $request->validate(['title'=>['required','string','max:180'],'reference_code'=>['nullable','string','max:80'],'status'=>['required',Rule::in(['draft','in_progress','completed','on_hold'])],'due_date'=>['nullable','date'],'notes'=>['nullable','string','max:5000']]); }
 private function authorizeOwner(PrivacyRequestAuditTrailReview $record): void { abort_unless((int)$record->user_id===(int)auth()->id(),404); }
}
