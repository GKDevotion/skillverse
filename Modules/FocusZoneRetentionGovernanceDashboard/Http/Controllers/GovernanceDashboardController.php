<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class GovernanceDashboardController extends Controller
{
    public function index(Request $request)
    {
        $userId = $request->user()->id;
        $exceptions = DB::table('focus_zone_retention_governance_exceptions')
            ->where('user_id', $userId)->whereNull('deleted_at');
        $decisions = DB::table('focus_zone_retention_governance_decisions')
            ->where('user_id', $userId)->whereNull('deleted_at');

        $metrics = [
            'open_exceptions' => (clone $exceptions)->whereIn('status', ['open','under_review'])->count(),
            'critical_exceptions' => (clone $exceptions)->where('severity','critical')->whereNotIn('status',['mitigated','closed'])->count(),
            'closed_exceptions' => (clone $exceptions)->whereIn('status',['mitigated','closed'])->count(),
            'approved_decisions' => (clone $decisions)->where('decision_status','approved')->count(),
            'pending_decisions' => (clone $decisions)->whereIn('decision_status',['draft','deferred'])->count(),
        ];

        return view('focus-zone-retention-governance-dashboard.index', compact('metrics'));
    }
}
