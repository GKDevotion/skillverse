<?php
namespace Modules\WeeklyFocusPlans\Http\Controllers;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Modules\WeeklyFocusPlans\Models\WeeklyFocusPlan;
class WeeklyFocusPlanController extends Controller {
 public function index(Request $request){$plans=WeeklyFocusPlan::where('user_id',$request->user()->id)->pluck('target_minutes','weekday');return view('weeklyfocusplans::index',compact('plans'));}
 public function update(Request $request){$data=$request->validate(['targets'=>'required|array','targets.*'=>'nullable|integer|min:0|max:720']);foreach($data['targets'] as $day=>$minutes){if(!is_numeric($day)||(int)$day<1||(int)$day>7)continue;if($minutes===null||$minutes==='')continue;WeeklyFocusPlan::updateOrCreate(['user_id'=>$request->user()->id,'weekday'=>(int)$day],['target_minutes'=>(int)$minutes]);}return back()->with('success','Weekly focus plan saved.');}
}