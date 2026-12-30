<?php

namespace App\Http\Controllers;

use App\Models\LearnerSelfDirectedLearningDecisionQualityReviews;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class LearnerSelfDirectedLearningDecisionQualityReviewsController extends Controller
{
    public function index(): View
    {
        $records = LearnerSelfDirectedLearningDecisionQualityReviews::query()->with('user')->latest()->paginate(15);

        return view('modules.learner_self_directed_learning_decision_quality_reviews.index', compact('records'));
    }

    public function create(): View
    {
        return view('modules.learner_self_directed_learning_decision_quality_reviews.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['nullable', 'string', 'max:180'],
            'description' => ['nullable', 'string', 'max:10000'],
        ]);

        $validated['user_id'] = $request->user()->id;
        LearnerSelfDirectedLearningDecisionQualityReviews::create($validated);

        return redirect()->route('learner-self-directed-learning-decision-quality-reviews.index')
            ->with('success', 'Record created successfully.');
    }

    public function show(LearnerSelfDirectedLearningDecisionQualityReviews $record): View
    {
        return view('modules.learner_self_directed_learning_decision_quality_reviews.show', compact('record'));
    }
}
