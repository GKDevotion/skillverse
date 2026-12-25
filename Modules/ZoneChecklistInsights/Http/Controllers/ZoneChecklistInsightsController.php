<?php
namespace Modules\ZoneChecklistInsights\Http\Controllers;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
class ZoneChecklistInsightsController extends Controller
{
    public function index(Request $request)
    {
        $userId = $request->user()->id;
        $from = now()->subDays(29)->toDateString();
        $to = now()->toDateString();
        $base = DB::table('zone_checklist_completions')->where('user_id', $userId)->whereBetween('completed_on', [$from, $to]);
        $summary = (clone $base)->selectRaw('COUNT(*) as completed_items, COUNT(DISTINCT completed_on) as active_days')->first();
        $daily = (clone $base)->selectRaw('completed_on, COUNT(*) as completed_count')->groupBy('completed_on')->orderBy('completed_on')->get();
        $byGroup = (clone $base)->join('zone_checklist_items', 'zone_checklist_completions.zone_checklist_item_id', '=', 'zone_checklist_items.id')
            ->selectRaw('zone_checklist_items.check_group, COUNT(*) as completed_count')
            ->groupBy('zone_checklist_items.check_group')->orderByDesc('completed_count')->get();
        return view('zonechecklistinsights::index', compact('summary', 'daily', 'byGroup', 'from', 'to'));
    }
}
