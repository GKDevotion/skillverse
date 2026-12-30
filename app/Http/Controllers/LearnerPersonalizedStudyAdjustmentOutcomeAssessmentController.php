<?php

namespace App\Http\Controllers;

use App\Models\LearnerPersonalizedStudyAdjustmentOutcomeAssessment;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class LearnerPersonalizedStudyAdjustmentOutcomeAssessmentController extends Controller
{
    public function index(): View
    {
        $records = LearnerPersonalizedStudyAdjustmentOutcomeAssessment::query()->latest()->paginate(15);

        return view('modules.learner_personalized_study_adjustment_outcome_assessment.index', compact('records'));
    }

    public function create(): View
    {
        return view('modules.learner_personalized_study_adjustment_outcome_assessment.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:180'],
            'description' => ['nullable', 'string'],
        ]);

        $validated['user_id'] = $request->user()->id;
        $record = LearnerPersonalizedStudyAdjustmentOutcomeAssessment::create($validated);

        return redirect()->route('learner-personalized-study-adjustment-outcome-assessments.show', $record)->with('success', 'Record created successfully.');
    }

    public function show(LearnerPersonalizedStudyAdjustmentOutcomeAssessment $record): View
    {
        return view('modules.learner_personalized_study_adjustment_outcome_assessment.show', compact('record'));
    }
}
