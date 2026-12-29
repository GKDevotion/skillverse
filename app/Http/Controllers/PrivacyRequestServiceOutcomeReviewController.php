<?php
namespace App\Http\Controllers;
use App\Models\PrivacyRequestServiceOutcomeReview;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
class PrivacyRequestServiceOutcomeReviewController extends Controller {
 public function index() { $records=PrivacyRequestServiceOutcomeReview::where('user_id',auth()->id())->latest()->paginate(15); return view('privacy-request-service-outcome-reviews.index',compact('records')); }
 public function create() { return view('privacy-request-service-outcome-reviews.form',['record'=>new PrivacyRequestServiceOutcomeReview()]); }
 public function store(Request $request) { $data=$this->validated($request); $data['user_id']=auth()->id(); $record=PrivacyRequestServiceOutcomeReview::create($data); return redirect()->route('privacy.request.service.outcome.reviews.show',$record)->with('success','Record created successfully.'); }
 public function show(PrivacyRequestServiceOutcomeReview $record) { $this->authorizeOwner($record); return view('privacy-request-service-outcome-reviews.show',compact('record')); }
 public function edit(PrivacyRequestServiceOutcomeReview $record) { $this->authorizeOwner($record); return view('privacy-request-service-outcome-reviews.form',compact('record')); }
 public function update(Request $request,PrivacyRequestServiceOutcomeReview $record) { $this->authorizeOwner($record); $record->update($this->validated($request)); return redirect()->route('privacy.request.service.outcome.reviews.show',$record)->with('success','Record updated successfully.'); }
 public function destroy(PrivacyRequestServiceOutcomeReview $record) { $this->authorizeOwner($record); $record->delete(); return redirect()->route('privacy.request.service.outcome.reviews.index')->with('success','Record deleted successfully.'); }
 private function validated(Request $request): array { return $request->validate(['title'=>['required','string','max:180'],'reference_code'=>['nullable','string','max:80'],'status'=>['required',Rule::in(['draft','in_progress','completed','on_hold'])],'due_date'=>['nullable','date'],'notes'=>['nullable','string','max:5000']]); }
 private function authorizeOwner(PrivacyRequestServiceOutcomeReview $record): void { abort_unless((int)$record->user_id===(int)auth()->id(),404); }
}
