<?php

namespace Modules\FocusZoneStatementDisputeReviews\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Modules\FocusZoneStatementDisputes\Models\StatementDispute;
use Modules\FocusZoneStatementDisputeReviews\Models\StatementDisputeReview;

class StatementDisputeReviewController extends Controller
{
    public function index()
    {
        $reviews = StatementDisputeReview::query()
            ->where('user_id', auth()->id())
            ->latest('reviewed_on')
            ->paginate(20);

        return view('focus-zone-dispute-reviews.index', compact('reviews'));
    }

    public function store(Request $request, StatementDispute $case)
    {
        abort_unless((int) $case->user_id === (int) auth()->id(), 404);
        abort_unless(in_array($case->status, ['resolved', 'closed'], true), 422, 'Only resolved or closed cases can be reviewed.');

        $data = $request->validate([
            'review_score' => ['required', 'integer', 'between:1,5'],
            'quality_rating' => ['required', Rule::in(['accurate', 'partially_accurate', 'inaccurate'])],
            'review_note' => ['nullable', 'string', 'max:3000'],
            'reviewed_on' => ['required', 'date'],
        ]);

        StatementDisputeReview::updateOrCreate(
            ['user_id' => auth()->id(), 'dispute_id' => $case->id],
            $data
        );

        return back()->with('success', 'Resolution review saved.');
    }
}
