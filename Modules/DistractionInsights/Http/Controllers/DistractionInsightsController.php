<?php
namespace Modules\DistractionInsights\Http\Controllers;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Modules\DistractionLog\Models\DistractionLog;
class DistractionInsightsController extends Controller {
    public function index(Request $request) {
        $base=DistractionLog::where('user_id',$request->user()->id)->where('occurred_at','>=',now()->subDays(29)->startOfDay());
        $total=(clone $base)->count();
        $minutes=(int)(clone $base)->sum('duration_minutes');
        $byCategory=(clone $base)->select('category_name',DB::raw('COUNT(*) as event_count'),DB::raw('SUM(duration_minutes) as total_minutes'))
            ->groupBy('category_name')->orderByDesc('total_minutes')->limit(12)->get();
        $daily=(clone $base)->select(DB::raw('DATE(occurred_at) as day'),DB::raw('COUNT(*) as event_count'),DB::raw('SUM(duration_minutes) as total_minutes'))
            ->groupBy(DB::raw('DATE(occurred_at)'))->orderBy('day')->get();
        return view('distractioninsights::index',compact('total','minutes','byCategory','daily'));
    }
}
