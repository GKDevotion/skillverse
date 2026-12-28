<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class RetentionClosureFollowupOverviewController extends Controller
{
    public function index()
    {
        $userId = Auth::id();
        $communicationTable = 'focus_zone_retention_closure_communications';
        $followupTable = 'focus_zone_retention_post_closure_followups';

        $communications = [
            'total' => 0, 'planned' => 0, 'follow_up_needed' => 0, 'closed' => 0,
        ];
        if (Schema::hasTable($communicationTable)) {
            $base = DB::table($communicationTable)->where('user_id', $userId);
            $communications['total'] = (clone $base)->count();
            foreach (['planned', 'follow_up_needed', 'closed'] as $status) {
                $communications[$status] = (clone $base)->where('status', $status)->count();
            }
        }

        $followups = [
            'total' => 0, 'open' => 0, 'in_progress' => 0, 'completed' => 0,
            'overdue' => 0, 'due_soon' => 0,
        ];
        if (Schema::hasTable($followupTable)) {
            $base = DB::table($followupTable)->where('user_id', $userId);
            $followups['total'] = (clone $base)->count();
            foreach (['open', 'in_progress', 'completed'] as $status) {
                $followups[$status] = (clone $base)->where('status', $status)->count();
            }
            $followups['overdue'] = (clone $base)->whereIn('status', ['open', 'in_progress'])
                ->whereNotNull('due_date')->whereDate('due_date', '<', now()->toDateString())->count();
            $followups['due_soon'] = (clone $base)->whereIn('status', ['open', 'in_progress'])
                ->whereNotNull('due_date')->whereBetween('due_date', [now()->toDateString(), now()->addDays(7)->toDateString()])->count();
        }

        return view('focus-zone-retention-closure-followup-overview.index', compact('communications', 'followups'));
    }
}
