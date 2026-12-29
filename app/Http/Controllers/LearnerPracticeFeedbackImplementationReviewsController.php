<?php
namespace App\Http\Controllers;

use App\Models\LearnerPracticeFeedbackImplementationReviews;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class LearnerPracticeFeedbackImplementationReviewsController extends Controller {
    public function index(): View {
        $records = LearnerPracticeFeedbackImplementationReviews::latest()->paginate(15);
        return view('modules.learner_practice_feedback_implementation_reviews.index', compact('records'));
    }

    public function create(): View {
        return view('modules.learner_practice_feedback_implementation_reviews.create');
    }

    public function store(Request $request): RedirectResponse {
        $validated = $request->validate([
            'title' => ['nullable', 'string', 'max:180'],
            'review_notes' => ['nullable', 'string'],
            'rating' => ['nullable', 'integer', 'between:1,5'],
            'status' => ['required', 'string', 'in:pending,in_progress,completed'],
        ]);

        $validated['user_id'] = $request->user()?->id;
        LearnerPracticeFeedbackImplementationReviews::create($validated);

        return redirect()->route('learner-practice-feedback-implementation-reviews.index')->with('success', 'Record created successfully.');
    }

    public function show(LearnerPracticeFeedbackImplementationReviews $record): View {
        return view('modules.learner_practice_feedback_implementation_reviews.show', compact('record'));
    }

    public function edit(LearnerPracticeFeedbackImplementationReviews $record): View {
        return view('modules.learner_practice_feedback_implementation_reviews.edit', compact('record'));
    }

    public function update(Request $request, LearnerPracticeFeedbackImplementationReviews $record): RedirectResponse {
        $validated = $request->validate([
            'title' => ['nullable', 'string', 'max:180'],
            'review_notes' => ['nullable', 'string'],
            'rating' => ['nullable', 'integer', 'between:1,5'],
            'status' => ['required', 'string', 'in:pending,in_progress,completed'],
        ]);

        $record->update($validated);
        return redirect()->route('learner-practice-feedback-implementation-reviews.index')->with('success', 'Record updated successfully.');
    }

    public function destroy(LearnerPracticeFeedbackImplementationReviews $record): RedirectResponse {
        $record->delete();
        return redirect()->route('learner-practice-feedback-implementation-reviews.index')->with('success', 'Record deleted successfully.');
    }
}
