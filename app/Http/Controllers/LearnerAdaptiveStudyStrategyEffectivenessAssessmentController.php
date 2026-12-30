<?php

namespace App\Http\Controllers;

use App\Models\LearnerAdaptiveStudyStrategyEffectivenessAssessment;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class LearnerAdaptiveStudyStrategyEffectivenessAssessmentController extends Controller
{
    public function index(): View
    {
        $records = LearnerAdaptiveStudyStrategyEffectivenessAssessment::query()->latest()->paginate(15);

        return view('modules.learner_adaptive_study_strategy_effectiveness_assessment.index', compact('records'));
    }

    public function create(): View
    {
        return view('modules.learner_adaptive_study_strategy_effectiveness_assessment.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:180'],
            'description' => ['nullable', 'string'],
        ]);

        $validated['user_id'] = $request->user()->id;
        $record = LearnerAdaptiveStudyStrategyEffectivenessAssessment::create($validated);

        return redirect()->route('learner-adaptive-study-strategy-effectiveness-assessments.show', $record)->with('success', 'Record created successfully.');
    }

    public function show(LearnerAdaptiveStudyStrategyEffectivenessAssessment $record): View
    {
        return view('modules.learner_adaptive_study_strategy_effectiveness_assessment.show', compact('record'));
    }
}
