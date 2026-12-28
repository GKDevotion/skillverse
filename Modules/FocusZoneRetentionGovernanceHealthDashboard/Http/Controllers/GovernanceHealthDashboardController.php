<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class GovernanceHealthDashboardController extends Controller
{
    public function index(Request $request)
    {
        $userId = $request->user()->id;

        $risks = DB::table('focus_zone_retention_governance_risks')
            ->where('user_id', $userId)->whereNull('deleted_at');
        $controls = DB::table('focus_zone_retention_governance_controls')
            ->where('user_id', $userId)->whereNull('deleted_at');

        $metrics = [
            'active_risks' => (clone $risks)->whereNotIn('status', ['closed'])->count(),
            'critical_risks' => (clone $risks)->where('risk_level', 'critical')->whereNotIn('status', ['closed'])->count(),
            'mitigating_risks' => (clone $risks)->where('status', 'mitigating')->count(),
            'implemented_controls' => (clone $controls)->where('implementation_status', 'implemented')->count(),
            'ineffective_controls' => (clone $controls)->where('effectiveness', 'ineffective')->count(),
            'tests_due' => (clone $controls)->whereNotNull('next_test_due')->whereDate('next_test_due', '<=', now()->toDateString())->count(),
        ];

        return view('focus-zone-retention-governance-health-dashboard.index', compact('metrics'));
    }
}
