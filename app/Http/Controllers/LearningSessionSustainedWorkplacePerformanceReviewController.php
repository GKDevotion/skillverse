<?php

namespace App\Http\Controllers;

use App\Models\LearningSessionSustainedWorkplacePerformanceReview;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class LearningSessionSustainedWorkplacePerformanceReviewController extends Controller
{
    public function index(): View
    {
        $records = LearningSessionSustainedWorkplacePerformanceReview::query()->latest()->paginate(15);

        return view('modules.learning_session_sustained_workplace_performance_review.index', compact('records'));
    }

    public function create(): View
    {
        return view('modules.learning_session_sustained_workplace_performance_review.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:180'],
            'description' => ['nullable', 'string'],
        ]);

        $validated['user_id'] = $request->user()->id;
        $record = LearningSessionSustainedWorkplacePerformanceReview::create($validated);

        return redirect()->route('learning-session-sustained-workplace-performance-reviews.show', $record)->with('success', 'Record created successfully.');
    }

    public function show(LearningSessionSustainedWorkplacePerformanceReview $record): View
    {
        return view('modules.learning_session_sustained_workplace_performance_review.show', compact('record'));
    }
}
