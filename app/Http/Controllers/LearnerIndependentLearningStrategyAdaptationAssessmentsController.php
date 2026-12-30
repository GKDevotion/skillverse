<?php

namespace App\Http\Controllers;

use App\Models\LearnerIndependentLearningStrategyAdaptationAssessments;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class LearnerIndependentLearningStrategyAdaptationAssessmentsController extends Controller
{
    public function index(): View
    {
        $records = LearnerIndependentLearningStrategyAdaptationAssessments::query()->with('user')->latest()->paginate(15);
        return view('modules.learner_independent_learning_strategy_adaptation_assessments.index', compact('records'));
    }

    public function create(): View
    {
        return view('modules.learner_independent_learning_strategy_adaptation_assessments.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['nullable', 'string', 'max:180'],
            'description' => ['nullable', 'string', 'max:10000'],
        ]);

        $validated['user_id'] = $request->user()->id;
        LearnerIndependentLearningStrategyAdaptationAssessments::create($validated);

        return redirect()->route('learner-independent-learning-strategy-adaptation-assessments.index')
            ->with('success', 'Record created successfully.');
    }

    public function show(LearnerIndependentLearningStrategyAdaptationAssessments $record): View
    {
        return view('modules.learner_independent_learning_strategy_adaptation_assessments.show', compact('record'));
    }
}
