<?php

namespace Modules\FocusZoneRetentionActionWorkload\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpFoundation\StreamedResponse;

class RetentionActionWorkloadController extends Controller
{
    public function index(Request $request)
    {
        $userId = (int) $request->user()->id;
        $actions = DB::table('focus_zone_retention_review_actions')
            ->where('user_id', $userId)->orderByDesc('created_at')->get();
        $milestones = DB::table('focus_zone_retention_action_milestones')
            ->where('user_id', $userId)->get();
        $dependencies = DB::table('focus_zone_retention_action_dependencies')
            ->where('user_id', $userId)->where('status', 'active')->get();
        $today = now()->toDateString();
        $summary = [
            'actions' => $actions->count(),
            'milestones' => $milestones->count(),
            'milestones_completed' => $milestones->where('status', 'completed')->count(),
            'milestones_overdue' => $milestones->filter(fn ($m) => $m->status === 'pending' && $m->due_on && $m->due_on < $today)->count(),
            'active_dependencies' => $dependencies->count(),
            'actions_with_prerequisites' => $dependencies->pluck('action_id')->unique()->count(),
        ];
        return view('focus-zone-retention-action-workload::index', compact('actions', 'milestones', 'dependencies', 'summary'));
    }

    public function export(Request $request): StreamedResponse
    {
        $userId = (int) $request->user()->id;
        $rows = DB::table('focus_zone_retention_action_milestones as m')
            ->join('focus_zone_retention_review_actions as a', function ($join) {
                $join->on('a.id', '=', 'm.action_id')->on('a.user_id', '=', 'm.user_id');
            })
            ->where('m.user_id', $userId)
            ->select('a.action_title', 'm.milestone_title', 'm.due_on', 'm.status', 'm.completed_at')
            ->orderBy('m.due_on')->get();
        return response()->streamDownload(function () use ($rows) {
            $out = fopen('php://output', 'w');
            fputcsv($out, ['Action', 'Milestone', 'Due date', 'Status', 'Completed at']);
            foreach ($rows as $row) fputcsv($out, (array) $row);
            fclose($out);
        }, 'retention-action-workload.csv', ['Content-Type' => 'text/csv; charset=UTF-8']);
    }
}
