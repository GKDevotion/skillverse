<?php

namespace App\Modules\FocusZoneRetentionImprovementDeliveryDashboard\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;

class FocusZoneRetentionImprovementDeliveryDashboardController extends Controller
{
    public function index()
    {
        $uid = auth()->id();
        $plans = DB::table('focus_zone_retention_improvement_action_plans')->where('user_id', $uid);
        $totalPlans = (clone $plans)->count();
        $activePlans = (clone $plans)->whereIn('status', ['planned', 'in_progress', 'blocked'])->count();
        $blockedPlans = (clone $plans)->where('status', 'blocked')->count();
        $overduePlans = (clone $plans)->whereNotNull('due_date')
            ->whereDate('due_date', '<', now()->toDateString())
            ->whereNotIn('status', ['completed', 'cancelled'])->count();
        $completedPlans = (clone $plans)->where('status', 'completed')->count();

        $updates = DB::table('focus_zone_retention_improvement_progress_updates')
            ->where('user_id', $uid);
        $totalUpdates = (clone $updates)->count();
        $latestUpdate = (clone $updates)->orderByDesc('update_date')->value('update_date');

        return view('focus-zone-retention-improvement-delivery-dashboard.index', compact(
            'totalPlans', 'activePlans', 'blockedPlans', 'overduePlans',
            'completedPlans', 'totalUpdates', 'latestUpdate'
        ));
    }
}
