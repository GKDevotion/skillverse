<?php

namespace App\Http\Controllers;

use App\Models\LearnerInterdisciplinaryProjectContributionAssessment;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class LearnerInterdisciplinaryProjectContributionAssessmentController extends Controller
{
    public function index(): View
    {
        $records = LearnerInterdisciplinaryProjectContributionAssessment::query()->latest()->paginate(15);

        return view('modules.learner_interdisciplinary_project_contribution_assessment.index', compact('records'));
    }

    public function create(): View
    {
        return view('modules.learner_interdisciplinary_project_contribution_assessment.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:180'],
            'description' => ['nullable', 'string'],
        ]);

        $validated['user_id'] = $request->user()->id;
        $record = LearnerInterdisciplinaryProjectContributionAssessment::create($validated);

        return redirect()->route('learner-interdisciplinary-project-contribution-assessments.show', $record)->with('success', 'Record created successfully.');
    }

    public function show(LearnerInterdisciplinaryProjectContributionAssessment $record): View
    {
        return view('modules.learner_interdisciplinary_project_contribution_assessment.show', compact('record'));
    }
}
