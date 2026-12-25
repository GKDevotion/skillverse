<?php
namespace Modules\FocusPeriodComparison\Http\Controllers;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Modules\StudyFocus\Models\StudyFocusSession;
class FocusPeriodComparisonController extends Controller {
    public function index(Request $request) {
        $period=$request->query('period','week');
        if(!in_array($period,['week','month'],true)) $period='week';
        $now=now();
        if($period==='month') {
            $currentStart=$now->copy()->startOfMonth(); $currentEnd=$now->copy()->endOfMonth();
            $previousStart=$currentStart->copy()->subMonthNoOverflow(); $previousEnd=$currentStart->copy()->subSecond();
            $currentLabel=$currentStart->format('F Y'); $previousLabel=$previousStart->format('F Y');
        } else {
            $currentStart=$now->copy()->startOfWeek(); $currentEnd=$now->copy()->endOfWeek();
            $previousStart=$currentStart->copy()->subWeek(); $previousEnd=$currentStart->copy()->subSecond();
            $currentLabel='This week'; $previousLabel='Previous week';
        }
        $base=StudyFocusSession::where('user_id',$request->user()->id);
        $currentMinutes=(int)(clone $base)->whereBetween('created_at',[$currentStart,$currentEnd])->sum('completed_minutes');
        $previousMinutes=(int)(clone $base)->whereBetween('created_at',[$previousStart,$previousEnd])->sum('completed_minutes');
        $currentCount=(int)(clone $base)->whereBetween('created_at',[$currentStart,$currentEnd])->count();
        $previousCount=(int)(clone $base)->whereBetween('created_at',[$previousStart,$previousEnd])->count();
        $change=$previousMinutes>0?round((($currentMinutes-$previousMinutes)/$previousMinutes)*100,1):null;
        return view('focusperiodcomparison::index',compact('period','currentMinutes','previousMinutes','currentCount','previousCount','currentLabel','previousLabel','change'));
    }
}
