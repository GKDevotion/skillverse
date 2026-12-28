<?php

namespace Modules\FocusZoneRetentionMilestoneInsights\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpFoundation\StreamedResponse;

class RetentionMilestoneInsightsController extends Controller
{
    public function index(Request $request)
    {
        $userId = $request->user()->id;
        $risks = DB::table('focus_zone_retention_milestone_risks')->where('user_id', $userId);
        $changes = DB::table('focus_zone_retention_milestone_changes')->where('user_id', $userId);

        $summary = [
            'total_risks' => (clone $risks)->count(),
            'open_risks' => (clone $risks)->whereIn('status', ['open', 'mitigating', 'monitoring'])->count(),
            'critical_risks' => (clone $risks)->where('severity', 'critical')->where('status', '!=', 'resolved')->count(),
            'resolved_risks' => (clone $risks)->where('status', 'resolved')->count(),
            'change_records' => (clone $changes)->count(),
            'recent_changes' => (clone $changes)->where('changed_at', '>=', now()->subDays(30))->count(),
        ];

        $riskRows = (clone $risks)->orderByDesc('created_at')->limit(10)->get();
        $changeRows = (clone $changes)->orderByDesc('changed_at')->limit(10)->get();

        return view('focus-zone-retention-milestone-insights::index', compact('summary', 'riskRows', 'changeRows'));
    }

    public function export(Request $request): StreamedResponse
    {
        $userId = $request->user()->id;
        $filename = 'retention-milestone-insights-' . now()->format('Ymd-His') . '.csv';

        return response()->streamDownload(function () use ($userId) {
            $out = fopen('php://output', 'w');
            fputcsv($out, ['Record type', 'Milestone ID', 'Title / Field', 'Severity / Old value', 'Status / New value', 'Date']);
            DB::table('focus_zone_retention_milestone_risks')->where('user_id', $userId)->orderBy('id')->get()
                ->each(fn ($r) => fputcsv($out, ['Risk', $r->milestone_id, $r->risk_title, $r->severity, $r->status, $r->created_at]));
            DB::table('focus_zone_retention_milestone_changes')->where('user_id', $userId)->orderBy('id')->get()
                ->each(fn ($c) => fputcsv($out, ['Change', $c->milestone_id, $c->field_name, $c->old_value, $c->new_value, $c->changed_at]));
            fclose($out);
        }, $filename, ['Content-Type' => 'text/csv; charset=UTF-8']);
    }
}
