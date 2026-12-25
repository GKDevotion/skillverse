<?php

namespace Modules\FocusZoneDisputeArchiveCompliance\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;
use Modules\FocusZoneDisputeArchive\Models\StatementDisputeArchive;
use Modules\FocusZoneDisputeRetentionReviews\Models\DisputeRetentionReview;
use Modules\FocusZoneDisputeLegalHolds\Models\DisputeLegalHold;

class DisputeArchiveComplianceController extends Controller
{
    public function index()
    {
        $userId = auth()->id();

        $activeArchives = StatementDisputeArchive::query()
            ->where('user_id', $userId)->whereNull('restored_at');

        $total = (clone $activeArchives)->count();
        $heldArchiveIds = DisputeLegalHold::query()
            ->where('user_id', $userId)->where('status', 'active')
            ->pluck('archive_id')->unique();

        $heldCount = $heldArchiveIds->count();

        $latestReviewIds = DisputeRetentionReview::query()
            ->where('user_id', $userId)
            ->select('archive_id', DB::raw('MAX(id) as latest_id'))
            ->groupBy('archive_id')
            ->pluck('latest_id');

        $latestReviews = DisputeRetentionReview::query()
            ->where('user_id', $userId)->whereIn('id', $latestReviewIds);

        $disposalCandidates = (clone $latestReviews)
            ->where('decision', 'eligible_for_disposal')
            ->pluck('archive_id')->unique();

        $protectedCandidates = $disposalCandidates->intersect($heldArchiveIds)->count();
        $unheldCandidates = $disposalCandidates->diff($heldArchiveIds)->count();

        return view('focus-zone-dispute-archive-compliance.index', compact(
            'total', 'heldCount', 'protectedCandidates', 'unheldCandidates'
        ));
    }
}
