<?php
namespace Modules\FocusZoneSessions\Http\Controllers;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Modules\FocusZones\Models\FocusZone;
use Modules\FocusZoneSessions\Models\FocusZoneSession;
class FocusZoneSessionController extends Controller {
    public function index(Request $request) {
        $zones=FocusZone::where('user_id',$request->user()->id)->where('is_active',true)->orderBy('name')->get();
        $sessions=FocusZoneSession::where('user_id',$request->user()->id)->with('zone')->latest('session_date')->paginate(15);
        return view('focuszonesessions::index',compact('zones','sessions'));
    }
    public function store(Request $request) {
        $data=$request->validate(['focus_zone_id'=>'nullable|integer','session_date'=>'required|date|before_or_equal:today','prepared_minutes'=>'required|integer|min:0|max:1440','readiness_rating'=>'nullable|integer|min:1|max:5','notes'=>'nullable|string|max:2000']);
        if (!empty($data['focus_zone_id'])) abort_unless(FocusZone::where('id',$data['focus_zone_id'])->where('user_id',$request->user()->id)->exists(),403);
        FocusZoneSession::updateOrCreate(['user_id'=>$request->user()->id,'session_date'=>$data['session_date'],'focus_zone_id'=>$data['focus_zone_id']??null],$data);
        return back()->with('success','Daily environment preparation saved.');
    }
}
