<?php
namespace Modules\FocusMilestoneReports\Http\Controllers;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Modules\FocusMilestones\Models\FocusMilestone;
use Modules\StudyFocus\Models\StudyFocusSession;
class FocusMilestoneReportController extends Controller {
    public function index(Request $request) {
        $milestones=FocusMilestone::where('user_id',$request->user()->id)->orderByDesc('starts_on')->get();
        $reports=[];
        foreach($milestones as $milestone) {
            $minutes=(int) StudyFocusSession::where('user_id',$request->user()->id)
                ->whereBetween('created_at',[$milestone->starts_on->copy()->startOfDay(),$milestone->ends_on->copy()->endOfDay()])
                ->sum('completed_minutes');
            $reports[]=['milestone'=>$milestone,'minutes'=>$minutes,'percent'=>$milestone->target_minutes>0?min(100,round($minutes/$milestone->target_minutes*100)):0];
        }
        return view('focusmilestonereports::index',compact('reports'));
    }
}
