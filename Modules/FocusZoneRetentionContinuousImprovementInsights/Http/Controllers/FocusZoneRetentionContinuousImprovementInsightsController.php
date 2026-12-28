<?php

namespace App\Modules\FocusZoneRetentionContinuousImprovementInsights\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class FocusZoneRetentionContinuousImprovementInsightsController extends Controller
{
    public function index()
    {
        $uid = auth()->id();
        $count = fn (string $table) => Schema::hasTable($table)
            ? DB::table($table)->where('user_id', $uid)->count() : 0;

        $measures = $count('focus_zone_retention_outcome_measures');
        $opportunities = $count('focus_zone_retention_improvement_opportunities');
        $implemented = Schema::hasTable('focus_zone_retention_improvement_opportunities')
            ? DB::table('focus_zone_retention_improvement_opportunities')
                ->where('user_id', $uid)->where('status', 'implemented')->count() : 0;
        $highPriorityOpen = Schema::hasTable('focus_zone_retention_improvement_opportunities')
            ? DB::table('focus_zone_retention_improvement_opportunities')
                ->where('user_id', $uid)->whereIn('priority', ['high', 'critical'])
                ->whereNotIn('status', ['implemented', 'rejected'])->count() : 0;
        $belowTarget = Schema::hasTable('focus_zone_retention_outcome_measures')
            ? DB::table('focus_zone_retention_outcome_measures')
                ->where('user_id', $uid)->where('status', 'below_target')->count() : 0;
        $tracking = Schema::hasTable('focus_zone_retention_outcome_measures')
            ? DB::table('focus_zone_retention_outcome_measures')
                ->where('user_id', $uid)->where('status', 'tracking')->count() : 0;

        return view('focus-zone-retention-continuous-improvement-insights.index', compact(
            'measures', 'opportunities', 'implemented', 'highPriorityOpen', 'belowTarget', 'tracking'
        ));
    }
}
