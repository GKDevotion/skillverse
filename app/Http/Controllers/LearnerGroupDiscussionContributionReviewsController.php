<?php
namespace App\Http\Controllers;

use App\Models\LearnerGroupDiscussionContributionReviews;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class LearnerGroupDiscussionContributionReviewsController extends Controller {
    public function index(): View {
        $records = LearnerGroupDiscussionContributionReviews::latest()->paginate(15);
        return view('modules.learner_group_discussion_contribution_reviews.index', compact('records'));
    }

    public function create(): View {
        return view('modules.learner_group_discussion_contribution_reviews.create');
    }

    public function store(Request $request): RedirectResponse {
        $validated = $request->validate([
            'title' => ['nullable', 'string', 'max:180'],
            'review_notes' => ['nullable', 'string'],
            'rating' => ['nullable', 'integer', 'between:1,5'],
            'status' => ['required', 'string', 'in:pending,in_progress,completed'],
        ]);

        $validated['user_id'] = $request->user()?->id;
        LearnerGroupDiscussionContributionReviews::create($validated);

        return redirect()->route('learner-group-discussion-contribution-reviews.index')->with('success', 'Record created successfully.');
    }

    public function show(LearnerGroupDiscussionContributionReviews $record): View {
        return view('modules.learner_group_discussion_contribution_reviews.show', compact('record'));
    }

    public function edit(LearnerGroupDiscussionContributionReviews $record): View {
        return view('modules.learner_group_discussion_contribution_reviews.edit', compact('record'));
    }

    public function update(Request $request, LearnerGroupDiscussionContributionReviews $record): RedirectResponse {
        $validated = $request->validate([
            'title' => ['nullable', 'string', 'max:180'],
            'review_notes' => ['nullable', 'string'],
            'rating' => ['nullable', 'integer', 'between:1,5'],
            'status' => ['required', 'string', 'in:pending,in_progress,completed'],
        ]);

        $record->update($validated);
        return redirect()->route('learner-group-discussion-contribution-reviews.index')->with('success', 'Record updated successfully.');
    }

    public function destroy(LearnerGroupDiscussionContributionReviews $record): RedirectResponse {
        $record->delete();
        return redirect()->route('learner-group-discussion-contribution-reviews.index')->with('success', 'Record deleted successfully.');
    }
}
