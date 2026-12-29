<?php

namespace App\Http\Controllers;

use App\Models\LearnerPracticeReadinessReviews;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class LearnerPracticeReadinessReviewsController extends Controller
{
    public function index(Request $request): View
    {
        $records = LearnerPracticeReadinessReviews::query()
            ->where('user_id', $request->user()->id)
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('modules.learner_practice_readiness_reviews.index', compact('records'));
    }

    public function create(): View
    {
        return view('modules.learner_practice_readiness_reviews.form', ['record' => new LearnerPracticeReadinessReviews()]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:180'],
            'reference' => ['nullable', 'string', 'max:100'],
            'status' => ['required', 'in:pending,in_progress,completed,on_hold'],
            'due_date' => ['nullable', 'date'],
            'notes' => ['nullable', 'string', 'max:10000'],
        ]);

        $request->user()->learner_practice_readiness_reviews()->create($data);

        return redirect()->route('sv.p609.index')->with('success', 'Record created successfully.');
    }

    public function show(Request $request, LearnerPracticeReadinessReviews $record): View
    {
        abort_unless($record->user_id === $request->user()->id, 403);
        return view('modules.learner_practice_readiness_reviews.show', compact('record'));
    }

    public function edit(Request $request, LearnerPracticeReadinessReviews $record): View
    {
        abort_unless($record->user_id === $request->user()->id, 403);
        return view('modules.learner_practice_readiness_reviews.form', compact('record'));
    }

    public function update(Request $request, LearnerPracticeReadinessReviews $record): RedirectResponse
    {
        abort_unless($record->user_id === $request->user()->id, 403);
        $data = $request->validate([
            'title' => ['required', 'string', 'max:180'],
            'reference' => ['nullable', 'string', 'max:100'],
            'status' => ['required', 'in:pending,in_progress,completed,on_hold'],
            'due_date' => ['nullable', 'date'],
            'notes' => ['nullable', 'string', 'max:10000'],
        ]);

        $record->update($data);
        return redirect()->route('sv.p609.index')->with('success', 'Record updated successfully.');
    }

    public function destroy(Request $request, LearnerPracticeReadinessReviews $record): RedirectResponse
    {
        abort_unless($record->user_id === $request->user()->id, 403);
        $record->delete();
        return redirect()->route('sv.p609.index')->with('success', 'Record deleted successfully.');
    }
}
