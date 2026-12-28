<?php
namespace Modules\FocusZoneRetentionComplianceReports\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Modules\FocusZoneRetentionReviewCompletion\Models\RetentionReviewCompletion;
use Modules\FocusZoneRetentionReviewReminders\Models\RetentionReviewReminder;

class RetentionComplianceReportController extends Controller
{
    public function index(Request $request)
    {
        $query = DB::table('focus_zone_dispute_retention_assignments as a')
            ->join('focus_zone_dispute_archives as ar', function ($join) {
                $join->on('ar.id', '=', 'a.archive_id')->on('ar.user_id', '=', 'a.user_id');
            })
            ->leftJoin('focus_zone_dispute_retention_policies as p', function ($join) {
                $join->on('p.id', '=', 'a.policy_id')->on('p.user_id', '=', 'a.user_id');
            })
            ->where('a.user_id', auth()->id());

        if ($request->filled('policy_id')) {
            $query->where('a.policy_id', $request->integer('policy_id'));
        }

        $assignments = $query->select('a.archive_id', 'a.policy_id', 'a.assigned_at', 'p.name as policy_name')
            ->orderByDesc('a.assigned_at')->get();

        $archiveIds = $assignments->pluck('archive_id')->all();
        $reviews = $archiveIds ? RetentionReviewCompletion::where('user_id', auth()->id())
            ->whereIn('archive_id', $archiveIds)->get()->groupBy('archive_id') : collect();

        $reminders = $archiveIds ? RetentionReviewReminder::where('user_id', auth()->id())
            ->whereIn('archive_id', $archiveIds)->get()->groupBy('archive_id') : collect();

        $rows = $assignments->map(function ($a) use ($reviews, $reminders) {
            $reviewList = $reviews->get($a->archive_id, collect());
            $reminderList = $reminders->get($a->archive_id, collect());
            $latest = $reviewList->sortByDesc('reviewed_on')->first();

            return (object) [
                'archive_id' => $a->archive_id,
                'policy_name' => $a->policy_name ?? 'Policy unavailable',
                'review_count' => $reviewList->count(),
                'last_reviewed' => $latest?->reviewed_on,
                'last_outcome' => $latest?->outcome,
                'pending_reminders' => $reminderList->where('status', 'pending')->count(),
                'completed_reminders' => $reminderList->where('status', 'completed')->count(),
            ];
        });

        $summary = [
            'assigned' => $rows->count(),
            'reviewed' => $rows->where('review_count', '>', 0)->count(),
            'not_reviewed' => $rows->where('review_count', 0)->count(),
            'pending_reminders' => $rows->sum('pending_reminders'),
            'completed_reviews' => $rows->sum('review_count'),
        ];

        $policies = DB::table('focus_zone_dispute_retention_policies')
            ->where('user_id', auth()->id())->orderBy('name')->get();

        return view('focus-zone-retention-compliance-reports.index',
            compact('rows', 'summary', 'policies'));
    }

    public function export(Request $request)
    {
        $response = $this->indexDataForExport($request);
        $filename = 'retention-compliance-' . now()->format('Ymd-His') . '.csv';

        return response()->streamDownload(function () use ($response) {
            $out = fopen('php://output', 'w');
            fputcsv($out, ['Archive ID', 'Policy', 'Review count', 'Last reviewed', 'Last outcome', 'Pending reminders']);
            foreach ($response as $row) {
                fputcsv($out, [$row->archive_id, $row->policy_name, $row->review_count,
                    $row->last_reviewed, $row->last_outcome, $row->pending_reminders]);
            }
            fclose($out);
        }, $filename, ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    private function indexDataForExport(Request $request)
    {
        $query = DB::table('focus_zone_dispute_retention_assignments as a')
            ->leftJoin('focus_zone_dispute_retention_policies as p', function ($join) {
                $join->on('p.id', '=', 'a.policy_id')->on('p.user_id', '=', 'a.user_id');
            })
            ->where('a.user_id', auth()->id());

        if ($request->filled('policy_id')) {
            $query->where('a.policy_id', $request->integer('policy_id'));
        }

        $rows = $query->select('a.archive_id', 'p.name as policy_name')->get();
        $ids = $rows->pluck('archive_id')->all();
        $reviews = $ids ? RetentionReviewCompletion::where('user_id', auth()->id())->whereIn('archive_id', $ids)->get()->groupBy('archive_id') : collect();
        $reminders = $ids ? RetentionReviewReminder::where('user_id', auth()->id())->whereIn('archive_id', $ids)->get()->groupBy('archive_id') : collect();

        return $rows->map(function ($a) use ($reviews, $reminders) {
            $r = $reviews->get($a->archive_id, collect());
            $latest = $r->sortByDesc('reviewed_on')->first();
            return (object) [
                'archive_id' => $a->archive_id,
                'policy_name' => $a->policy_name ?? 'Policy unavailable',
                'review_count' => $r->count(),
                'last_reviewed' => $latest?->reviewed_on?->toDateString(),
                'last_outcome' => $latest?->outcome,
                'pending_reminders' => $reminders->get($a->archive_id, collect())->where('status', 'pending')->count(),
            ];
        });
    }
}
