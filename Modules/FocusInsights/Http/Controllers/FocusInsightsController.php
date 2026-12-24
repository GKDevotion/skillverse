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

        $base = DB::table('study_focus_sessions')->where('user_id', $userId)
            ->whereBetween('started_at', [$from, $to]);
        $totalMinutes = (clone $base)->sum('completed_minutes');
        $sessionCount = (clone $base)->count();
        $daily = (clone $base)->selectRaw('DATE(started_at) as day, SUM(completed_minutes) as minutes, COUNT(*) as sessions')
            ->groupBy('day')->orderBy('day')->get();
        $goalTotals = (clone $base)->whereNotNull('focus_goal_id')
            ->join('focus_goals', 'focus_goals.id', '=', 'study_focus_sessions.focus_goal_id')
            ->select('focus_goals.title', DB::raw('SUM(study_focus_sessions.completed_minutes) as minutes'))
            ->groupBy('focus_goals.id', 'focus_goals.title')->orderByDesc('minutes')->limit(8)->get();

        return view('focusinsights::index', compact('from', 'to', 'totalMinutes', 'sessionCount', 'daily', 'goalTotals'));
    }

    public function export(Request $request)
    {
        $userId = $request->user()->id;
        $from = $request->date('from')?->startOfDay() ?? now()->subDays(29)->startOfDay();
        $to = $request->date('to')?->endOfDay() ?? now()->endOfDay();
        abort_if($from->gt($to), 422, 'Invalid date range.');

        $rows = DB::table('study_focus_sessions')
            ->leftJoin('focus_goals', 'focus_goals.id', '=', 'study_focus_sessions.focus_goal_id')
            ->where('study_focus_sessions.user_id', $userId)
            ->whereBetween('study_focus_sessions.started_at', [$from, $to])
            ->orderBy('study_focus_sessions.started_at')
            ->get(['study_focus_sessions.label', 'study_focus_sessions.completed_minutes',
                'study_focus_sessions.planned_minutes', 'study_focus_sessions.started_at',
                'focus_goals.title as goal_title']);

        $filename = 'skillverse-focus-history-'.$from->toDateString().'-'.$to->toDateString().'.csv';
        return response()->streamDownload(function () use ($rows) {
            $out = fopen('php://output', 'w');
            fputcsv($out, ['Activity', 'Goal', 'Completed minutes', 'Planned minutes', 'Started at']);
            foreach ($rows as $row) {
                fputcsv($out, [$row->label, $row->goal_title, $row->completed_minutes, $row->planned_minutes, $row->started_at]);
            }
            fclose($out);
        }, $filename, ['Content-Type' => 'text/csv; charset=UTF-8']);
    }
}
