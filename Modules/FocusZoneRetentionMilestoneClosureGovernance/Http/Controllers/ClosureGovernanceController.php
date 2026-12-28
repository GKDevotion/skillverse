<?php

namespace Modules\FocusZoneRetentionMilestoneClosureGovernance\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class ClosureGovernanceController extends Controller
{
    public function index()
    {
        $userId = Auth::id();
        $tableMap = [
            'handoffs' => 'focus_zone_retention_milestone_closure_handoffs',
            'archive' => 'focus_zone_retention_milestone_closure_archive',
            'approvals' => 'focus_zone_retention_milestone_closure_approvals',
            'exceptions' => 'focus_zone_retention_milestone_closure_exceptions',
            'reopens' => 'focus_zone_retention_milestone_reopen_requests',
            'lessons' => 'focus_zone_retention_milestone_closure_lessons',
        ];

        $available = [];
        $metrics = [];
        foreach ($tableMap as $key => $table) {
            $available[$key] = DB::getSchemaBuilder()->hasTable($table);
            $metrics[$key] = $available[$key]
                ? DB::table($table)->where('user_id', $userId)->count()
                : null;
        }

        $openExceptions = $available['exceptions']
            ? DB::table($tableMap['exceptions'])->where('user_id', $userId)->whereIn('status', ['open', 'under_review'])->count()
            : null;
        $pendingApprovals = $available['approvals']
            ? DB::table($tableMap['approvals'])->where('user_id', $userId)->where('status', 'pending')->count()
            : null;
        $handoffsAwaiting = $available['handoffs']
            ? DB::table($tableMap['handoffs'])->where('user_id', $userId)->whereIn('status', ['draft', 'sent'])->count()
            : null;

        $archiveReviewsDue = $available['archive']
            ? DB::table($tableMap['archive'])->where('user_id', $userId)
                ->whereNotNull('review_due_on')->whereDate('review_due_on', '<=', now()->toDateString())
                ->whereNotIn('retention_status', ['disposed', 'on_hold'])->count()
            : null;

        return view('focus-zone-retention-milestone-closure-governance.index', compact(
            'available', 'metrics', 'openExceptions', 'pendingApprovals',
            'handoffsAwaiting', 'archiveReviewsDue'
        ));
    }
}
