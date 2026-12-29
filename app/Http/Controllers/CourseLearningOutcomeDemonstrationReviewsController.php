<?php

namespace App\Http\Controllers;

use App\Models\CourseLearningOutcomeDemonstrationReviews;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CourseLearningOutcomeDemonstrationReviewsController extends Controller
{
    public function index(): View
    {
        $records = CourseLearningOutcomeDemonstrationReviews::query()
            ->with('user')
            ->latest()
            ->paginate(15);

        return view('modules.course_learning_outcome_demonstration_reviews.index', compact('records'));
    }

    public function create(): View
    {
        return view('modules.course_learning_outcome_demonstration_reviews.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['nullable', 'string', 'max:180'],
            'description' => ['nullable', 'string', 'max:10000'],
        ]);

        $validated['user_id'] = $request->user()->id;
        CourseLearningOutcomeDemonstrationReviews::create($validated);

        return redirect()->route('course-learning-outcome-demonstration-reviews.index')
            ->with('success', 'Record created successfully.');
    }

    public function show(CourseLearningOutcomeDemonstrationReviews $record): View
    {
        return view('modules.course_learning_outcome_demonstration_reviews.show', compact('record'));
    }
}
