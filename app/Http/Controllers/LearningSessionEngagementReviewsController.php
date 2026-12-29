<?php

namespace App\Http\Controllers;

use App\Models\LearningSessionEngagementReviews;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class LearningSessionEngagementReviewsController extends Controller
{
    public function index(Request $request): View
    {
        $records = LearningSessionEngagementReviews::query()
            ->where('user_id', $request->user()->id)
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('modules.learning_session_engagement_reviews.index', compact('records'));
    }

    public function create(): View
    {
        return view('modules.learning_session_engagement_reviews.form', ['record' => new LearningSessionEngagementReviews()]);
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

        $request->user()->learning_session_engagement_reviews()->create($data);

        return redirect()->route('sv.p615.index')->with('success', 'Record created successfully.');
    }

    public function show(Request $request, LearningSessionEngagementReviews $record): View
    {
        abort_unless($record->user_id === $request->user()->id, 403);
        return view('modules.learning_session_engagement_reviews.show', compact('record'));
    }

    public function edit(Request $request, LearningSessionEngagementReviews $record): View
    {
        abort_unless($record->user_id === $request->user()->id, 403);
        return view('modules.learning_session_engagement_reviews.form', compact('record'));
    }

    public function update(Request $request, LearningSessionEngagementReviews $record): RedirectResponse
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
        return redirect()->route('sv.p615.index')->with('success', 'Record updated successfully.');
    }

    public function destroy(Request $request, LearningSessionEngagementReviews $record): RedirectResponse
    {
        abort_unless($record->user_id === $request->user()->id, 403);
        $record->delete();
        return redirect()->route('sv.p615.index')->with('success', 'Record deleted successfully.');
    }
}
