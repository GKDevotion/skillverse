<?php

namespace App\Http\Controllers;

use App\Models\LearnerLearningAdaptabilityReview;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class LearnerLearningAdaptabilityReviewController extends Controller
{
    public function index(Request $request): View
    {
        $records = LearnerLearningAdaptabilityReview::query()
            ->where('user_id', $request->user()->id)
            ->latest()
            ->paginate(15);

        return view('modules.learner_learning_adaptability_reviews.index', compact('records'));
    }

    public function create(): View
    {
        return view('modules.learner_learning_adaptability_reviews.form', ['record' => new LearnerLearningAdaptabilityReview()]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request);
        $request->user()->learner_learning_adaptability_reviews()->create($data);

        return redirect()->route('sv.p576.index')->with('success', 'Record created successfully.');
    }

    public function edit(Request $request, LearnerLearningAdaptabilityReview $record): View
    {
        abort_unless($record->user_id === $request->user()->id, 403);

        return view('modules.learner_learning_adaptability_reviews.form', compact('record'));
    }

    public function update(Request $request, LearnerLearningAdaptabilityReview $record): RedirectResponse
    {
        abort_unless($record->user_id === $request->user()->id, 403);
        $record->update($this->validated($request));

        return redirect()->route('sv.p576.index')->with('success', 'Record updated successfully.');
    }

    public function destroy(Request $request, LearnerLearningAdaptabilityReview $record): RedirectResponse
    {
        abort_unless($record->user_id === $request->user()->id, 403);
        $record->delete();

        return redirect()->route('sv.p576.index')->with('success', 'Record deleted successfully.');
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
