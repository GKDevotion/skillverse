<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class RetentionSustainmentHealthController extends Controller
{
    public function index()
    {
        $uid = Auth::id();
        $checkpoints = ['total' => 0, 'scheduled' => 0, 'completed' => 0, 'missed' => 0, 'overdue' => 0];
        $issues = ['total' => 0, 'open' => 0, 'mitigating' => 0, 'resolved' => 0, 'critical' => 0, 'high' => 0, 'past_target' => 0];

        $checkpointTable = 'focus_zone_retention_sustainment_checkpoints';
        if (Schema::hasTable($checkpointTable)) {
            $q = DB::table($checkpointTable)->where('user_id', $uid);
            $checkpoints['total'] = (clone $q)->count();
            foreach (['scheduled', 'completed', 'missed'] as $s) {
                $checkpoints[$s] = (clone $q)->where('status', $s)->count();
            }
            $checkpoints['overdue'] = (clone $q)->where('status', 'scheduled')
                ->whereNotNull('scheduled_for')->whereDate('scheduled_for', '<', now()->toDateString())->count();
        }

        $issueTable = 'focus_zone_retention_sustainment_issues';
        if (Schema::hasTable($issueTable)) {
            $q = DB::table($issueTable)->where('user_id', $uid);
            $issues['total'] = (clone $q)->count();
            foreach (['open', 'mitigating', 'resolved'] as $s) {
                $issues[$s] = (clone $q)->where('issue_status', $s)->count();
            }
            foreach (['critical', 'high'] as $s) {
                $issues[$s] = (clone $q)->where('severity', $s)->whereIn('issue_status', ['open', 'mitigating'])->count();
            }
            $issues['past_target'] = (clone $q)->whereIn('issue_status', ['open', 'mitigating'])
                ->whereNotNull('target_resolution_date')
                ->whereDate('target_resolution_date', '<', now()->toDateString())->count();
        }

        return view('focus-zone-retention-sustainment-health.index', compact('checkpoints', 'issues'));
    }
}
