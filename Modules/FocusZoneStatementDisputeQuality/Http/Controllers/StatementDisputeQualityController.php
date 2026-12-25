<?php

namespace Modules\FocusZoneStatementDisputeQuality\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;
use Modules\FocusZoneStatementDisputeReviews\Models\StatementDisputeReview;
use Modules\FocusZoneStatementDisputeReopenRequests\Models\StatementDisputeReopenRequest;

class StatementDisputeQualityController extends Controller
{
    public function index()
    {
        $userId = auth()->id();

        $reviewStats = StatementDisputeReview::query()
            ->where('user_id', $userId)
            ->selectRaw('COUNT(*) as review_count, AVG(review_score) as average_score')
            ->first();

        $qualityBreakdown = StatementDisputeReview::query()
            ->where('user_id', $userId)
            ->select('quality_rating', DB::raw('COUNT(*) as total'))
            ->groupBy('quality_rating')
            ->pluck('total', 'quality_rating');

        $reopenBreakdown = StatementDisputeReopenRequest::query()
            ->where('user_id', $userId)
            ->select('status', DB::raw('COUNT(*) as total'))
            ->groupBy('status')
            ->pluck('total', 'status');

        return view('focus-zone-dispute-quality.index', [
            'reviewCount' => (int) ($reviewStats->review_count ?? 0),
            'averageScore' => round((float) ($reviewStats->average_score ?? 0), 2),
            'qualityBreakdown' => $qualityBreakdown,
            'reopenBreakdown' => $reopenBreakdown,
        ]);
    }
}
