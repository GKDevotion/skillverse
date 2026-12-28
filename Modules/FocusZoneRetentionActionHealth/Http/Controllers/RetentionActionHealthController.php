<?php

namespace Modules\FocusZoneRetentionActionHealth\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class RetentionActionHealthController extends Controller
{
    public function index(Request $request)
    {
        $userId = $request->user()->id;
        $actions = DB::table('focus_zone_retention_review_actions as a')
            ->leftJoin('focus_zone_retention_action_escalations as x', function ($join) {
                $join->on('x.action_id', '=', 'a.id')->on('x.user_id', '=', 'a.user_id')->where('x.status', 'open');
            })
            ->leftJoin('focus_zone_retention_action_checklists as c', function ($join) {
                $join->on('c.action_id', '=', 'a.id')->on('c.user_id', '=', 'a.user_id');
            })
            ->where('a.user_id', $userId)
            ->select(
                'a.id', 'a.archive_id', 'a.action_title', 'a.status', 'a.due_on',
                DB::raw('COUNT(DISTINCT x.id) as open_escalations'),
                DB::raw('COUNT(DISTINCT c.id) as checklist_items'),
                DB::raw('COUNT(DISTINCT CASE WHEN c.is_completed = 1 THEN c.id END) as completed_checklist_items')
            )
            ->groupBy('a.id', 'a.archive_id', 'a.action_title', 'a.status', 'a.due_on')
            ->orderByRaw("CASE WHEN a.status = 'pending' THEN 0 ELSE 1 END")
            ->orderBy('a.due_on')
            ->paginate(25);

        $summary = [
            'total' => DB::table('focus_zone_retention_review_actions')->where('user_id', $userId)->count(),
            'overdue' => DB::table('focus_zone_retention_review_actions')->where('user_id', $userId)
                ->where('status', 'pending')->whereNotNull('due_on')->whereDate('due_on', '<', today())->count(),
            'open_escalations' => DB::table('focus_zone_retention_action_escalations')->where('user_id', $userId)->whereIn('status', ['open', 'in_review'])->count(),
            'checklist_pending' => DB::table('focus_zone_retention_action_checklists')->where('user_id', $userId)->where('is_completed', false)->count(),
        ];

        return view('focus-zone-retention-action-health.index', compact('actions', 'summary'));
    }

    public function export(Request $request)
    {
        $rows = DB::table('focus_zone_retention_review_actions as a')
            ->where('a.user_id', $request->user()->id)
            ->orderBy('a.due_on')
            ->get(['a.id', 'a.archive_id', 'a.action_title', 'a.status', 'a.due_on', 'a.completed_at']);

        return response()->streamDownload(function () use ($rows) {
            $out = fopen('php://output', 'w');
            fputcsv($out, ['Action ID', 'Archive ID', 'Action Title', 'Status', 'Due On', 'Completed At']);
            foreach ($rows as $row) {
                fputcsv($out, [$row->id, $row->archive_id, $row->action_title, $row->status, $row->due_on, $row->completed_at]);
            }
            fclose($out);
        }, 'retention-action-health-'.now()->format('Ymd-His').'.csv', ['Content-Type' => 'text/csv; charset=UTF-8']);
    }
}
