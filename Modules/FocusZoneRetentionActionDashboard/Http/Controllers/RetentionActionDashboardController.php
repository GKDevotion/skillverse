<?php

namespace Modules\FocusZoneRetentionActionDashboard\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class RetentionActionDashboardController extends Controller
{
    public function index(Request $request)
    {
        $userId = $request->user()->id;
        $base = DB::table('focus_zone_retention_review_actions')->where('user_id', $userId);

        $summary = [
            'total' => (clone $base)->count(),
            'pending' => (clone $base)->where('status', 'pending')->count(),
            'overdue' => (clone $base)->where('status', 'pending')->whereNotNull('due_on')->whereDate('due_on', '<', today())->count(),
            'completed' => (clone $base)->where('status', 'completed')->count(),
            'evidence' => DB::table('focus_zone_retention_action_evidence')->where('user_id', $userId)->count(),
        ];

        $actions = DB::table('focus_zone_retention_review_actions as a')
            ->leftJoin('focus_zone_retention_action_evidence as e', function ($join) {
                $join->on('e.action_id', '=', 'a.id')->on('e.user_id', '=', 'a.user_id');
            })
            ->where('a.user_id', $userId)
            ->select('a.id', 'a.archive_id', 'a.action_title', 'a.due_on', 'a.status', DB::raw('COUNT(e.id) as evidence_count'))
            ->groupBy('a.id', 'a.archive_id', 'a.action_title', 'a.due_on', 'a.status')
            ->orderByRaw("CASE WHEN a.status = 'pending' THEN 0 ELSE 1 END")
            ->orderBy('a.due_on')->paginate(20);

        return view('focus-zone-retention-action-dashboard.index', compact('summary', 'actions'));
    }

    public function export(Request $request)
    {
        $rows = DB::table('focus_zone_retention_review_actions')
            ->where('user_id', $request->user()->id)
            ->orderBy('due_on')->get(['id', 'archive_id', 'action_title', 'details', 'due_on', 'status', 'completed_at']);

        $filename = 'retention-action-report-'.now()->format('Ymd-His').'.csv';
        return response()->streamDownload(function () use ($rows) {
            $out = fopen('php://output', 'w');
            fputcsv($out, ['ID', 'Archive ID', 'Action', 'Details', 'Due On', 'Status', 'Completed At']);
            foreach ($rows as $row) {
                fputcsv($out, [$row->id, $row->archive_id, $row->action_title, $row->details, $row->due_on, $row->status, $row->completed_at]);
            }
            fclose($out);
        }, $filename, ['Content-Type' => 'text/csv; charset=UTF-8']);
    }
}
