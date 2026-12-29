<?php

namespace App\Http\Controllers;

use App\Models\LearningResourceCriticalThinkingDevelopmentReviews;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class LearningResourceCriticalThinkingDevelopmentReviewsController extends Controller
{
    public function index(): View
    {
        $records = LearningResourceCriticalThinkingDevelopmentReviews::query()
            ->with('user')
            ->latest()
            ->paginate(15);

        return view('modules.learning_resource_critical_thinking_development_reviews.index', compact('records'));
    }

    public function create(): View
    {
        return view('modules.learning_resource_critical_thinking_development_reviews.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['nullable', 'string', 'max:180'],
            'description' => ['nullable', 'string', 'max:10000'],
        ]);

        $validated['user_id'] = $request->user()->id;
        LearningResourceCriticalThinkingDevelopmentReviews::create($validated);

        return redirect()->route('learning-resource-critical-thinking-development-reviews.index')
            ->with('success', 'Record created successfully.');
    }

    public function show(LearningResourceCriticalThinkingDevelopmentReviews $record): View
    {
        return view('modules.learning_resource_critical_thinking_development_reviews.show', compact('record'));
    }
}
