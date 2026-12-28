<?php

namespace App\Modules\FocusZoneRetentionImprovementGovernance\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;

class FocusZoneRetentionImprovementGovernanceController extends Controller
{
    public function index()
    {
        $uid = auth()->id();

        $plans = DB::table('focus_zone_retention_improvement_action_plans')->where('user_id', $uid);
        $reviews = DB::table('focus_zone_retention_improvement_plan_reviews')->where('user_id', $uid);
        $lessons = DB::table('focus_zone_retention_improvement_lessons')->where('user_id', $uid);

        $planCount = (clone $plans)->count();
        $completedPlans = (clone $plans)->where('status', 'completed')->count();
        $blockedPlans = (clone $plans)->where('status', 'blocked')->count();
        $overduePlans = (clone $plans)->whereNotNull('due_date')
            ->whereDate('due_date', '<', now()->toDateString())
            ->whereNotIn('status', ['completed', 'cancelled'])->count();

        $reviewCount = (clone $reviews)->count();
        $averageEffectiveness = (clone $reviews)->whereNotNull('effectiveness_score')->avg('effectiveness_score');
        $lessonsCount = (clone $lessons)->count();
        $privateLessons = (clone $lessons)->where('visibility', 'private')->count();

        return view('focus-zone-retention-improvement-governance.index', compact(
            'planCount', 'completedPlans', 'blockedPlans', 'overduePlans',
            'reviewCount', 'averageEffectiveness', 'lessonsCount', 'privateLessons'
        ));
    }
}
