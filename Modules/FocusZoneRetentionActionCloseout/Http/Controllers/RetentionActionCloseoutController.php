<?php

namespace Modules\FocusZoneRetentionActionCloseout\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class RetentionActionCloseoutController extends Controller
{
    public function index(Request $request)
    {
        $userId = $request->user()->id;

        $actions = DB::table('focus_zone_retention_review_actions as a')
            ->leftJoin('focus_zone_retention_action_evidence as e', function ($join) {
                $join->on('e.action_id', '=', 'a.id')->on('e.user_id', '=', 'a.user_id');
            })
            ->leftJoin('focus_zone_retention_action_notes as n', function ($join) {
                $join->on('n.action_id', '=', 'a.id')->on('n.user_id', '=', 'a.user_id');
            })
            ->where('a.user_id', $userId)
            ->whereIn('a.status', ['completed', 'cancelled'])
            ->select(
                'a.id', 'a.archive_id', 'a.action_title', 'a.status',
                'a.completed_at', 'a.due_on',
                DB::raw('COUNT(DISTINCT e.id) as evidence_count'),
                DB::raw('COUNT(DISTINCT n.id) as note_count')
            )
            ->groupBy('a.id', 'a.archive_id', 'a.action_title', 'a.status', 'a.completed_at', 'a.due_on')
            ->orderByDesc('a.completed_at')->paginate(20);

        $totals = [
            'completed' => DB::table('focus_zone_retention_review_actions')->where('user_id', $userId)->where('status', 'completed')->count(),
            'completed_with_evidence' => DB::table('focus_zone_retention_review_actions as a')
                ->where('a.user_id', $userId)->where('a.status', 'completed')
                ->whereExists(function ($q) {
                    $q->selectRaw('1')->from('focus_zone_retention_action_evidence as e')
                        ->whereColumn('e.action_id', 'a.id')->whereColumn('e.user_id', 'a.user_id');
                })->count(),
            'completed_without_evidence' => DB::table('focus_zone_retention_review_actions as a')
                ->where('a.user_id', $userId)->where('a.status', 'completed')
                ->whereNotExists(function ($q) {
                    $q->selectRaw('1')->from('focus_zone_retention_action_evidence as e')
                        ->whereColumn('e.action_id', 'a.id')->whereColumn('e.user_id', 'a.user_id');
                })->count(),
        ];

        return view('focus-zone-retention-action-closeout.index', compact('actions', 'totals'));
    }
}
