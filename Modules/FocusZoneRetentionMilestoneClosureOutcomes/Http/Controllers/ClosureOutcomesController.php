<?php

namespace Modules\FocusZoneRetentionMilestoneClosureOutcomes\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class ClosureOutcomesController extends Controller
{
    public function index()
    {
        $userId = Auth::id();
        $tables = [
            'reopen' => 'focus_zone_retention_milestone_reopen_requests',
            'lessons' => 'focus_zone_retention_milestone_closure_lessons',
            'approvals' => 'focus_zone_retention_milestone_closure_approvals',
            'exceptions' => 'focus_zone_retention_milestone_closure_exceptions',
        ];
        $available = [];
        $counts = [];
        foreach ($tables as $key => $table) {
            $available[$key] = DB::getSchemaBuilder()->hasTable($table);
            $counts[$key] = $available[$key]
                ? DB::table($table)->where('user_id', $userId)->count()
                : null;
        }

        $recentLessons = $available['lessons']
            ? DB::table($tables['lessons'])->where('user_id', $userId)->latest()->limit(6)->get()
            : collect();
        $recentReopens = $available['reopen']
            ? DB::table($tables['reopen'])->where('user_id', $userId)->latest()->limit(6)->get()
            : collect();

        return view('focus-zone-retention-milestone-closure-outcomes.index', compact(
            'available', 'counts', 'recentLessons', 'recentReopens'
        ));
    }

    public function export()
    {
        $userId = Auth::id();
        $exports = [
            ['focus_zone_retention_milestone_reopen_requests', 'reopen_request', ['milestone_id', 'title', 'status', 'priority']],
            ['focus_zone_retention_milestone_closure_lessons', 'lesson', ['milestone_id', 'title', 'lesson_type', 'impact_level']],
            ['focus_zone_retention_milestone_closure_approvals', 'approval_request', ['milestone_id', 'request_title', 'status', 'requested_reviewer']],
            ['focus_zone_retention_milestone_closure_exceptions', 'exception', ['milestone_id', 'title', 'status', 'exception_type']],
        ];

        return response()->streamDownload(function () use ($userId, $exports) {
            $out = fopen('php://output', 'w');
            fputcsv($out, ['record_type', 'milestone_id', 'title', 'status_or_type', 'detail']);
            foreach ($exports as [$table, $kind, $columns]) {
                if (!DB::getSchemaBuilder()->hasTable($table)) continue;
                foreach (DB::table($table)->where('user_id', $userId)->orderByDesc('id')->get() as $record) {
                    $values = [];
                    foreach ($columns as $column) $values[] = $record->{$column} ?? '';
                    fputcsv($out, array_merge([$kind], $values));
                }
            }
            fclose($out);
        }, 'skillverse-milestone-closure-outcomes.csv', ['Content-Type' => 'text/csv']);
    }
}
