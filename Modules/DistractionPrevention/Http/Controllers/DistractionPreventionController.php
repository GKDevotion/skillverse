<?php

namespace Modules\DistractionPrevention\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

class DistractionPreventionController extends Controller
{
    public function index(Request $request)
    {
        $userId = $request->user()->id;
        $from = Carbon::today()->subDays(29)->toDateString();
        $to = Carbon::today()->toDateString();

        $triggerCount = DB::table('distraction_triggers')
            ->where('user_id', $userId)->whereBetween('noticed_on', [$from, $to])->count();

        $occurrences = (int) DB::table('distraction_triggers')
            ->where('user_id', $userId)->whereBetween('noticed_on', [$from, $to])->sum('occurrences');

        $topTriggers = DB::table('distraction_triggers')
            ->select('trigger_name', DB::raw('SUM(occurrences) as total_occurrences'))
            ->where('user_id', $userId)->whereBetween('noticed_on', [$from, $to])
            ->groupBy('trigger_name')->orderByDesc('total_occurrences')->limit(5)->get();

        $activeStrategies = DB::table('distraction_strategies')
            ->where('user_id', $userId)->where('is_active', true)
            ->orderBy('title')->get();

        $activeTriggers = DB::table('distraction_triggers')
            ->where('user_id', $userId)->where('is_active', true)
            ->orderByDesc('noticed_on')->limit(10)->get();

        return view('distractionprevention::index', compact(
            'from', 'to', 'triggerCount', 'occurrences', 'topTriggers',
            'activeStrategies', 'activeTriggers'
        ));
    }
}
