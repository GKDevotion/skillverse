<?php

namespace App\Http\Controllers;

use App\Models\LearnerIndependentLearningAdaptabilityAssessments;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class LearnerIndependentLearningAdaptabilityAssessmentsController extends Controller
{
    public function index(): View
    {
        $records = LearnerIndependentLearningAdaptabilityAssessments::query()
            ->with('user')
            ->latest()
            ->paginate(15);

        return view('modules.learner_independent_learning_adaptability_assessments.index', compact('records'));
    }

    public function create(): View
    {
        return view('modules.learner_independent_learning_adaptability_assessments.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['nullable', 'string', 'max:180'],
            'description' => ['nullable', 'string', 'max:10000'],
        ]);

        $validated['user_id'] = $request->user()->id;
        LearnerIndependentLearningAdaptabilityAssessments::create($validated);

        return redirect()->route('learner-independent-learning-adaptability-assessments.index')
            ->with('success', 'Record created successfully.');
    }

    public function show(LearnerIndependentLearningAdaptabilityAssessments $record): View
    {
        return view('modules.learner_independent_learning_adaptability_assessments.show', compact('record'));
    }
}
