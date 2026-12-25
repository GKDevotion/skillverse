<?php

namespace Modules\FocusZoneDisputeRetentionReviews\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Modules\FocusZoneDisputeArchive\Models\StatementDisputeArchive;
use Modules\FocusZoneDisputeRetentionReviews\Models\DisputeRetentionReview;

class DisputeRetentionReviewController extends Controller
{
    public function index()
    {
        $reviews = DisputeRetentionReview::query()
            ->where('user_id', auth()->id())
            ->latest('reviewed_on')
            ->paginate(25);

        return view('focus-zone-dispute-retention-reviews.index', compact('reviews'));
    }

    public function store(Request $request, StatementDisputeArchive $archive)
    {
        abort_unless((int) $archive->user_id === (int) auth()->id(), 404);
        abort_unless($archive->restored_at === null, 422, 'Only active archive entries can be reviewed.');

        $data = $request->validate([
            'decision' => ['required', Rule::in(['retain', 'eligible_for_disposal', 'needs_legal_review'])],
            'review_reason' => ['required', Rule::in(['business_need', 'legal_requirement', 'duplicate_record', 'retention_expired', 'other'])],
            'review_note' => ['nullable', 'string', 'max:3000'],
            'reviewed_on' => ['required', 'date'],
        ]);

        DisputeRetentionReview::create([
            'user_id' => auth()->id(),
            'archive_id' => $archive->id,
            ...$data,
        ]);

        return back()->with('success', 'Retention review decision recorded. No record was deleted.');
    }
}
