<?php

namespace Modules\FocusInsights\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class FocusInsightsController extends Controller
{
    public function index(Request $request)
    {
        $userId = $request->user()->id;
        $from = $request->date('from')?->startOfDay() ?? now()->subDays(6)->startOfDay();
        $to = $request->date('to')?->endOfDay() ?? now()->endOfDay();

        if ($from->gt($to)) {
            return back()->withErrors(['from' => 'Start date must be before end date.']);
        }

        $base = DB::table('study_focus_sessions')
            ->where('user_id', $userId)
            ->whereBetween('started_at', [$from, $to]);

        $totalMinutes = (clone $base)->sum('completed_minutes');
        $sessionCount = (clone $base)->count();
        $daily = (clone $base)->selectRaw('DATE(started_at) as day, SUM(completed_minutes) as minutes, COUNT(*) as sessions')
            ->groupBy('day')->orderBy('day')->get();

        return view('focusinsights::index', compact('from', 'to', 'totalMinutes', 'sessionCount', 'daily'));
    }
}
