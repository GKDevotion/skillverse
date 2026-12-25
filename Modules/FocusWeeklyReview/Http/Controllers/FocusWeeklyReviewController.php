<?php

namespace Modules\FocusWeeklyReview\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

class FocusWeeklyReviewController extends Controller
{
    public function index(Request $request)
    {
        $userId = $request->user()->id;
        $start = Carbon::today()->subDays(6)->toDateString();
        $end = Carbon::today()->toDateString();

        $checks = DB::table('focus_environment_checks')
            ->where('user_id', $userId)->whereBetween('checked_on', [$start, $end])
            ->orderBy('checked_on')->get();

        $checkDays = $checks->count();
        $itemsChecked = (int) $checks->sum('items_checked');
        $itemsTotal = (int) $checks->sum('items_total');

        $focusMinutes = 0;
        $focusSessions = 0;
        if (DB::getSchemaBuilder()->hasTable('study_focus_sessions')) {
            $query = DB::table('study_focus_sessions')
                ->where('user_id', $userId)
                ->whereBetween(DB::raw('DATE(created_at)'), [$start, $end]);

            if (DB::getSchemaBuilder()->hasColumn('study_focus_sessions', 'completed_minutes')) {
                $focusMinutes = (int) (clone $query)->sum('completed_minutes');
            }
            $focusSessions = (clone $query)->count();
        }

        $averageCompletion = $itemsTotal > 0
            ? round(($itemsChecked / $itemsTotal) * 100)
            : null;

        return view('focusweeklyreview::index', compact(
            'start', 'end', 'checks', 'checkDays', 'itemsChecked',
            'itemsTotal', 'focusMinutes', 'focusSessions', 'averageCompletion'
        ));
    }
}
