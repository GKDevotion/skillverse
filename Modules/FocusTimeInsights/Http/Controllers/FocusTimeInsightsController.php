<?php
namespace Modules\FocusTimeInsights\Http\Controllers;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Modules\StudyFocus\Models\StudyFocusSession;
class FocusTimeInsightsController extends Controller {
    public function index(Request $request) {
        $sessions=StudyFocusSession::where('user_id',$request->user()->id)
            ->where('created_at','>=',now()->subDays(89)->startOfDay())
            ->get(['completed_minutes','created_at']);
        $weekday=array_fill(1,7,0); $hour=array_fill(0,23,0);
        $minutes=0;
        foreach($sessions as $session) {
            $mins=(int)$session->completed_minutes; $minutes+=$mins;
            $weekday[(int)$session->created_at->dayOfWeekIso]+=$mins;
            $hour[(int)$session->created_at->format('G')]+=$mins;
        }
        $weekdayLabels=[1=>'Monday',2=>'Tuesday',3=>'Wednesday',4=>'Thursday',5=>'Friday',6=>'Saturday',7=>'Sunday'];
        $bestDay=array_search(max($weekday),$weekday,true);
        $bestHour=array_search(max($hour),$hour,true);
        $activeDays=$sessions->map(fn($s)=>$s->created_at->toDateString())->unique()->count();
        return view('focustimeinsights::index',compact('weekday','hour','weekdayLabels','bestDay','bestHour','minutes','activeDays','sessions'));
    }
}
