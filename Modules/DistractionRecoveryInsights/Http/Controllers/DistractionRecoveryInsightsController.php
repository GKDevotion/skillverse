<?php
namespace Modules\DistractionRecoveryInsights\Http\Controllers;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Modules\DistractionLog\Models\DistractionLog;
use Modules\DistractionRecovery\Models\DistractionRecoveryAction;
class DistractionRecoveryInsightsController extends Controller {
    public function index(Request $request) {
        $userId=$request->user()->id; $from=now()->subDays(6)->startOfDay(); $to=now()->endOfDay();
        $logs=DistractionLog::where('user_id',$userId)->whereBetween('occurred_at',[$from,$to]);
        $actions=DistractionRecoveryAction::where('user_id',$userId)->whereBetween('recorded_at',[$from,$to]);
        $distractionCount=(clone $logs)->count();
        $distractionMinutes=(int)(clone $logs)->sum('duration_minutes');
        $recoveryCount=(clone $actions)->count();
        $averageReturn=(int)round((clone $actions)->whereNotNull('return_to_focus_minutes')->avg('return_to_focus_minutes') ?? 0);
        $recentActions=(clone $actions)->latest('recorded_at')->limit(10)->get();
        $topCategories=(clone $logs)->selectRaw("COALESCE(category_name, 'Uncategorized') as label, COUNT(*) as total")
            ->groupBy('category_name')->orderByDesc('total')->limit(5)->get();
        return view('distractionrecoveryinsights::index',compact('distractionCount','distractionMinutes','recoveryCount','averageReturn','recentActions','topCategories'));
    }
}
