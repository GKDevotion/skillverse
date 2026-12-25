<?php

namespace Modules\DistractionPlanReviews\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

class DistractionPlanReviewController extends Controller
{
    public function index(Request $request)
    {
        $userId = $request->user()->id;
        $from = Carbon::today()->subDays(6)->toDateString();
        $to = Carbon::today()->toDateString();

        $plans = DB::table('distraction_action_plans')
            ->where('user_id', $userId)
            ->orderByRaw("CASE status WHEN 'active' THEN 0 WHEN 'paused' THEN 1 ELSE 2 END")
            ->orderBy('title')->get();

        $practisedThisWeek = DB::table('distraction_action_plans')
            ->where('user_id', $userId)
            ->whereNotNull('last_completed_at')
            ->whereBetween(DB::raw('DATE(last_completed_at)'), [$from, $to])
            ->count();

        $totalPractice = (int) DB::table('distraction_action_plans')
            ->where('user_id', $userId)->sum('completion_count');

        $activeCount = $plans->where('status', 'active')->count();
        $completedCount = $plans->where('status', 'completed')->count();

        return view('distractionplanreviews::index', compact(
            'plans', 'from', 'to', 'practisedThisWeek', 'totalPractice',
            'activeCount', 'completedCount'
        ));
    }
}
