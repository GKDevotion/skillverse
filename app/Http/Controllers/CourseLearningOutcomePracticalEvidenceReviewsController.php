<?php

namespace App\Http\Controllers;

use App\Models\CourseLearningOutcomePracticalEvidenceReviews;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CourseLearningOutcomePracticalEvidenceReviewsController extends Controller
{
    public function index(): View
    {
        $records = CourseLearningOutcomePracticalEvidenceReviews::query()->with('user')->latest()->paginate(15);

        return view('modules.course_learning_outcome_practical_evidence_reviews.index', compact('records'));
    }

    public function create(): View
    {
        return view('modules.course_learning_outcome_practical_evidence_reviews.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['nullable', 'string', 'max:180'],
            'description' => ['nullable', 'string', 'max:10000'],
        ]);

        $validated['user_id'] = $request->user()->id;
        CourseLearningOutcomePracticalEvidenceReviews::create($validated);

        return redirect()->route('course-learning-outcome-practical-evidence-reviews.index')
            ->with('success', 'Record created successfully.');
    }

    public function show(CourseLearningOutcomePracticalEvidenceReviews $record): View
    {
        return view('modules.course_learning_outcome_practical_evidence_reviews.show', compact('record'));
    }
}
