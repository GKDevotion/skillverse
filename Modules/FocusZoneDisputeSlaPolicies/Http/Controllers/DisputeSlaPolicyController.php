<?php
namespace Modules\FocusZoneDisputeSlaPolicies\Http\Controllers;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Modules\FocusZoneDisputeSlaPolicies\Models\DisputeSlaPolicy;
class DisputeSlaPolicyController extends Controller {
 public function index(){ $policies=DisputeSlaPolicy::where('user_id',auth()->id())->latest()->paginate(20);return view('focuszonedisputeslapolicies::index',compact('policies')); }
 public function store(Request $request){$data=$request->validate(['name'=>['required','string','max:120'],'priority'=>['required','in:standard,high,critical'],'response_hours'=>['required','integer','min:1','max:8760'],'resolution_hours'=>['required','integer','min:1','max:8760']]);$data['user_id']=auth()->id();$data['is_active']=$request->boolean('is_active',true);DisputeSlaPolicy::create($data);return back()->with('success','SLA policy template created.');}
 public function update(Request $request,DisputeSlaPolicy $policy){$this->owned($policy);$data=$request->validate(['name'=>['required','string','max:120'],'priority'=>['required','in:standard,high,critical'],'response_hours'=>['required','integer','min:1','max:8760'],'resolution_hours'=>['required','integer','min:1','max:8760']]);$data['is_active']=$request->boolean('is_active');$policy->update($data);return back()->with('success','SLA policy updated.');}
 public function destroy(DisputeSlaPolicy $policy){$this->owned($policy);$policy->delete();return back()->with('success','SLA policy deleted.');}
 private function owned(DisputeSlaPolicy $policy):void{abort_unless((int)$policy->user_id===(int)auth()->id(),404);}
}
