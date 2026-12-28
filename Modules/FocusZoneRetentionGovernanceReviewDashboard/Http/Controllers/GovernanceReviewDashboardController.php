<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class GovernanceReviewDashboardController extends Controller
{
    public function index(Request $request)
    {
        $uid = $request->user()->id;
        $reviews = DB::table('focus_zone_retention_governance_review_schedules')
            ->where('user_id',$uid)->whereNull('deleted_at');
        $findings = DB::table('focus_zone_retention_governance_review_findings')
            ->where('user_id',$uid)->whereNull('deleted_at');

        $metrics = [
            'planned_reviews'=>(clone $reviews)->where('review_status','planned')->count(),
            'active_reviews'=>(clone $reviews)->where('review_status','in_progress')->count(),
            'completed_reviews'=>(clone $reviews)->where('review_status','completed')->count(),
            'open_findings'=>(clone $findings)->whereIn('finding_status',['open','action_planned','in_progress'])->count(),
            'critical_findings'=>(clone $findings)->where('finding_severity','critical')->whereNotIn('finding_status',['closed','accepted'])->count(),
            'overdue_findings'=>(clone $findings)->whereNotNull('target_date')->whereDate('target_date','<',now()->toDateString())->whereNotIn('finding_status',['closed','accepted'])->count(),
        ];

        return view('focus-zone-retention-governance-review-dashboard.index',compact('metrics'));
    }
}
