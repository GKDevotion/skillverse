<?php

namespace Modules\FocusZoneRetentionMilestoneGovernance\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpFoundation\StreamedResponse;

class RetentionMilestoneGovernanceController extends Controller
{
    public function index(Request $request)
    {
        $userId = $request->user()->id;

        $summary = [
            'decisions' => DB::table('focus_zone_retention_milestone_decisions')->where('user_id', $userId)->count(),
            'active_decisions' => DB::table('focus_zone_retention_milestone_decisions')->where('user_id', $userId)->where('status', 'active')->count(),
            'acknowledgements' => DB::table('focus_zone_retention_milestone_acknowledgements')->where('user_id', $userId)->count(),
            'accepted' => DB::table('focus_zone_retention_milestone_acknowledgements')->where('user_id', $userId)->where('acknowledgement_type', 'accepted')->count(),
            'declined' => DB::table('focus_zone_retention_milestone_acknowledgements')->where('user_id', $userId)->where('acknowledgement_type', 'declined')->count(),
        ];

        $decisions = DB::table('focus_zone_retention_milestone_decisions')->where('user_id', $userId)->latest('decided_on')->limit(8)->get();
        $acknowledgements = DB::table('focus_zone_retention_milestone_acknowledgements')->where('user_id', $userId)->latest('acknowledged_on')->limit(8)->get();

        return view('focus-zone-retention-milestone-governance::index', compact('summary', 'decisions', 'acknowledgements'));
    }

    public function export(Request $request): StreamedResponse
    {
        $userId = $request->user()->id;
        $filename = 'retention-milestone-governance-' . now()->format('Ymd-His') . '.csv';

        return response()->streamDownload(function () use ($userId) {
            $out = fopen('php://output', 'w');
            fputcsv($out, ['Type', 'Milestone ID', 'Name / Title', 'Classification', 'Details / Comment', 'Date', 'Status']);
            DB::table('focus_zone_retention_milestone_decisions')->where('user_id', $userId)->orderBy('id')->get()
                ->each(fn ($r) => fputcsv($out, ['Decision', $r->milestone_id, $r->decision_title, $r->decision_type, $r->decision_details, $r->decided_on, $r->status]));
            DB::table('focus_zone_retention_milestone_acknowledgements')->where('user_id', $userId)->orderBy('id')->get()
                ->each(fn ($r) => fputcsv($out, ['Acknowledgement', $r->milestone_id, $r->participant_name, $r->acknowledgement_type, $r->comment, $r->acknowledged_on, $r->reference_code]));
            fclose($out);
        }, $filename, ['Content-Type' => 'text/csv; charset=UTF-8']);
    }
}
