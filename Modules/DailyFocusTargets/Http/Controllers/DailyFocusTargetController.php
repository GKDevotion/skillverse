<?php
namespace Modules\DailyFocusTargets\Http\Controllers;
use App\Http\Controllers\Controller; use Illuminate\Http\Request; use Modules\DailyFocusTargets\Models\DailyFocusTarget; use Modules\StudyFocus\Models\StudyFocusSession;
class DailyFocusTargetController extends Controller {
 public function index(Request $r){$date=now()->toDateString();$target=DailyFocusTarget::firstOrCreate(['user_id'=>$r->user()->id,'target_date'=>$date],['target_minutes'=>60]);$minutes=(int)StudyFocusSession::where('user_id',$r->user()->id)->whereDate('created_at',$date)->sum('completed_minutes');$progress=min(100,(int)floor($minutes/max(1,$target->target_minutes)*100));return view('dailyfocustargets::index',compact('target','minutes','progress'));}
 public function update(Request $r){$d=$r->validate(['target_minutes'=>'required|integer|min:5|max:720']);DailyFocusTarget::updateOrCreate(['user_id'=>$r->user()->id,'target_date'=>now()->toDateString()],$d);return back()->with('success','Daily target updated.');}
}