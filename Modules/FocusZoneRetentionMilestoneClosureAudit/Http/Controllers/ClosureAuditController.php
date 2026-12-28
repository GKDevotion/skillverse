<?php

namespace Modules\FocusZoneRetentionMilestoneClosureAudit\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class ClosureAuditController extends Controller
{
    public function index()
    {
        $userId = Auth::id();
        $approvalsExists = DB::getSchemaBuilder()->hasTable('focus_zone_retention_milestone_closure_approvals');
        $exceptionsExists = DB::getSchemaBuilder()->hasTable('focus_zone_retention_milestone_closure_exceptions');

        $approvalCounts = $approvalsExists
            ? DB::table('focus_zone_retention_milestone_closure_approvals')->where('user_id', $userId)
                ->selectRaw("status, COUNT(*) as total")->groupBy('status')->pluck('total', 'status')
            : collect();

        $exceptionCounts = $exceptionsExists
            ? DB::table('focus_zone_retention_milestone_closure_exceptions')->where('user_id', $userId)
                ->selectRaw("status, COUNT(*) as total")->groupBy('status')->pluck('total', 'status')
            : collect();

        $recentApprovals = $approvalsExists
            ? DB::table('focus_zone_retention_milestone_closure_approvals')->where('user_id', $userId)->latest()->limit(8)->get()
            : collect();

        $recentExceptions = $exceptionsExists
            ? DB::table('focus_zone_retention_milestone_closure_exceptions')->where('user_id', $userId)->latest()->limit(8)->get()
            : collect();

        return view('focus-zone-retention-milestone-closure-audit.index', compact(
            'approvalCounts', 'exceptionCounts', 'recentApprovals', 'recentExceptions',
            'approvalsExists', 'exceptionsExists'
        ));
    }

    public function export()
    {
        $userId = Auth::id();
        $rows = [];
        foreach ([
            ['focus_zone_retention_milestone_closure_approvals', 'approval_request'],
            ['focus_zone_retention_milestone_closure_exceptions', 'closure_exception'],
        ] as [$table, $kind]) {
            if (!DB::getSchemaBuilder()->hasTable($table)) {
                continue;
            }
            foreach (DB::table($table)->where('user_id', $userId)->orderByDesc('id')->get() as $row) {
                $rows[] = [$kind, $row->milestone_id ?? '', $row->status ?? '', $row->created_at ?? ''];
            }
        }

        return response()->streamDownload(function () use ($rows) {
            $out = fopen('php://output', 'w');
            fputcsv($out, ['record_type', 'milestone_id', 'status', 'created_at']);
            foreach ($rows as $row) fputcsv($out, $row);
            fclose($out);
        }, 'skillverse-milestone-closure-audit.csv', ['Content-Type' => 'text/csv']);
    }
}
