<?php

namespace App\Modules\FocusZoneRetentionSustainmentInsights\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class FocusZoneRetentionSustainmentInsightsController extends Controller
{
    public function index()
    {
        $uid = auth()->id();
        $count = fn (string $table) => Schema::hasTable($table)
            ? DB::table($table)->where('user_id', $uid)->count() : 0;

        $evidence = $count('focus_zone_retention_sustainment_evidence');
        $reviews = $count('focus_zone_retention_sustainment_reviews');
        $checkpoints = $count('focus_zone_retention_sustainment_checkpoints');
        $issues = $count('focus_zone_retention_sustainment_issues');

        $overdueCheckpoints = Schema::hasTable('focus_zone_retention_sustainment_checkpoints')
            ? DB::table('focus_zone_retention_sustainment_checkpoints')
                ->where('user_id', $uid)->whereDate('due_date', '<', now()->toDateString())
                ->whereNotIn('status', ['completed', 'cancelled'])->count() : 0;

        $openIssues = Schema::hasTable('focus_zone_retention_sustainment_issues')
            ? DB::table('focus_zone_retention_sustainment_issues')
                ->where('user_id', $uid)->whereNotIn('status', ['resolved', 'closed'])->count() : 0;

        return view('focus-zone-retention-sustainment-insights.index', compact(
            'evidence', 'reviews', 'checkpoints', 'issues', 'overdueCheckpoints', 'openIssues'
        ));
    }
}
