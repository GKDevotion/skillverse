<?php

namespace App\Http\Controllers;

use App\Models\LearningActivityReflectivePracticeQualityReviews;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class LearningActivityReflectivePracticeQualityReviewsController extends Controller
{
    public function index(): View
    {
        $records = LearningActivityReflectivePracticeQualityReviews::query()
            ->with('user')
            ->latest()
            ->paginate(15);

        return view('modules.learning_activity_reflective_practice_quality_reviews.index', compact('records'));
    }

    public function create(): View
    {
        return view('modules.learning_activity_reflective_practice_quality_reviews.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['nullable', 'string', 'max:180'],
            'description' => ['nullable', 'string', 'max:10000'],
        ]);

        $validated['user_id'] = $request->user()->id;
        LearningActivityReflectivePracticeQualityReviews::create($validated);

        return redirect()->route('learning-activity-reflective-practice-quality-reviews.index')
            ->with('success', 'Record created successfully.');
    }

    public function show(LearningActivityReflectivePracticeQualityReviews $record): View
    {
        return view('modules.learning_activity_reflective_practice_quality_reviews.show', compact('record'));
    }
}
