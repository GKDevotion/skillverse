<?php

namespace App\Http\Controllers;

use App\Models\RetentionPostClosureReview;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class RetentionPostClosureReviewController extends Controller
{
    public function index()
    {
        $items = RetentionPostClosureReview::where('user_id', Auth::id())
            ->orderByDesc('review_date')->paginate(15);

        return view('focus-zone-retention-post-closure-reviews.index', compact('items'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'milestone_id' => ['nullable', 'integer', 'min:1'],
            'review_title' => ['required', 'string', 'max:180'],
            'review_date' => ['nullable', 'date'],
            'review_type' => ['required', Rule::in(['effectiveness', 'quality', 'compliance', 'sustainability', 'other'])],
            'effectiveness_score' => ['nullable', 'integer', 'between:1,5'],
            'review_status' => ['required', Rule::in(['planned', 'in_progress', 'completed', 'deferred'])],
            'findings' => ['nullable', 'string', 'max:5000'],
            'recommended_action' => ['nullable', 'string', 'max:3000'],
        ]);

        $data['user_id'] = Auth::id();
        RetentionPostClosureReview::create($data);

        return back()->with('success', 'Post-closure review recorded.');
    }

    public function update(Request $request, RetentionPostClosureReview $review)
    {
        abort_unless($review->user_id === Auth::id(), 404);

        $data = $request->validate([
            'review_title' => ['required', 'string', 'max:180'],
            'review_date' => ['nullable', 'date'],
            'review_type' => ['required', Rule::in(['effectiveness', 'quality', 'compliance', 'sustainability', 'other'])],
            'effectiveness_score' => ['nullable', 'integer', 'between:1,5'],
            'review_status' => ['required', Rule::in(['planned', 'in_progress', 'completed', 'deferred'])],
            'findings' => ['nullable', 'string', 'max:5000'],
            'recommended_action' => ['nullable', 'string', 'max:3000'],
        ]);

        $review->update($data);

        return back()->with('success', 'Review updated.');
    }

    public function destroy(RetentionPostClosureReview $review)
    {
        abort_unless($review->user_id === Auth::id(), 404);
        $review->delete();

        return back()->with('success', 'Review deleted.');
    }
}
