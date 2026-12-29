<?php

namespace App\Http\Controllers;

use App\Models\LearnerPracticeProgressReview;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class LearnerPracticeProgressReviewController extends Controller
{
    public function index(Request $request): View
    {
        $records = LearnerPracticeProgressReview::query()
            ->where('user_id', $request->user()->id)
            ->latest()
            ->paginate(15);

        return view('modules.learner_practice_progress_reviews.index', compact('records'));
    }

    public function create(): View
    {
        return view('modules.learner_practice_progress_reviews.form', ['record' => new LearnerPracticeProgressReview()]);
    }

    public function store(Request $request): RedirectResponse
    {
        $request->user()->learner_practice_progress_reviews()->create($this->validated($request));

        return redirect()->route('sv.p599.index')->with('success', 'Record created successfully.');
    }

    public function edit(Request $request, LearnerPracticeProgressReview $record): View
    {
        abort_unless($record->user_id === $request->user()->id, 403);

        return view('modules.learner_practice_progress_reviews.form', compact('record'));
    }

    public function update(Request $request, LearnerPracticeProgressReview $record): RedirectResponse
    {
        abort_unless($record->user_id === $request->user()->id, 403);
        $record->update($this->validated($request));

        return redirect()->route('sv.p599.index')->with('success', 'Record updated successfully.');
    }

    public function destroy(Request $request, LearnerPracticeProgressReview $record): RedirectResponse
    {
        abort_unless($record->user_id === $request->user()->id, 403);
        $record->delete();

        return redirect()->route('sv.p599.index')->with('success', 'Record deleted successfully.');
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'title' => ['required', 'string', 'max:180'],
            'reference_code' => ['nullable', 'string', 'max:80'],
            'status' => ['required', 'in:draft,in_review,approved,rejected,completed'],
            'review_date' => ['nullable', 'date'],
            'due_date' => ['nullable', 'date'],
            'notes' => ['nullable', 'string', 'max:5000'],
        ]);
    }
}
