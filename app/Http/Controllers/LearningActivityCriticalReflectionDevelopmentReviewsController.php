<?php

namespace App\Http\Controllers;

use App\Models\LearningActivityCriticalReflectionDevelopmentReviews;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class LearningActivityCriticalReflectionDevelopmentReviewsController extends Controller
{
    public function index(): View
    {
        $records = LearningActivityCriticalReflectionDevelopmentReviews::query()->with('user')->latest()->paginate(15);
        return view('modules.learning_activity_critical_reflection_development_reviews.index', compact('records'));
    }

    public function create(): View
    {
        return view('modules.learning_activity_critical_reflection_development_reviews.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['nullable', 'string', 'max:180'],
            'description' => ['nullable', 'string', 'max:10000'],
        ]);

        $validated['user_id'] = $request->user()->id;
        LearningActivityCriticalReflectionDevelopmentReviews::create($validated);

        return redirect()->route('learning-activity-critical-reflection-development-reviews.index')
            ->with('success', 'Record created successfully.');
    }

    public function show(LearningActivityCriticalReflectionDevelopmentReviews $record): View
    {
        return view('modules.learning_activity_critical_reflection_development_reviews.show', compact('record'));
    }
}
