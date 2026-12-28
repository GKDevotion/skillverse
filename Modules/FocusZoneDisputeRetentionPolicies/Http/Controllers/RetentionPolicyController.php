<?php
namespace Modules\FocusZoneDisputeRetentionPolicies\Http\Controllers;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Modules\FocusZoneDisputeRetentionPolicies\Models\DisputeRetentionPolicy;
class RetentionPolicyController extends Controller {
 public function index(){ $policies=DisputeRetentionPolicy::where('user_id',auth()->id())->latest()->paginate(15); return view('focus-zone-retention-policies.index',compact('policies')); }
 public function create(){ return view('focus-zone-retention-policies.form',['policy'=>new DisputeRetentionPolicy()]); }
 public function store(Request $r){ $d=$this->validated($r); $d['user_id']=auth()->id(); DisputeRetentionPolicy::create($d); return redirect()->route('focus-zone.dispute-retention-policies.index')->with('success','Policy created.'); }
 public function edit(DisputeRetentionPolicy $policy){ $this->owner($policy); return view('focus-zone-retention-policies.form',compact('policy')); }
 public function update(Request $r,DisputeRetentionPolicy $policy){ $this->owner($policy); $policy->update($this->validated($r)); return redirect()->route('focus-zone.dispute-retention-policies.index')->with('success','Policy updated.'); }
 public function toggleStatus(DisputeRetentionPolicy $policy){ $this->owner($policy); $policy->update(['is_active'=>!$policy->is_active]); return back()->with('success','Policy status updated.'); }
 private function validated(Request $r):array{return $r->validate(['name'=>'required|string|max:120','category'=>'required|string|max:50','retention_days'=>'required|integer|min:1|max:36500','review_interval_days'=>'required|integer|min:1|max:36500','notes'=>'nullable|string|max:5000']);}
 private function owner(DisputeRetentionPolicy $p):void{abort_unless((int)$p->user_id===(int)auth()->id(),404);}
}
