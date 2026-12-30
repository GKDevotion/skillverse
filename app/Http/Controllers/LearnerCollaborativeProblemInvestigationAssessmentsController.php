<?php

namespace App\Http\Controllers;

use App\Models\LearnerCollaborativeProblemInvestigationAssessments;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class LearnerCollaborativeProblemInvestigationAssessmentsController extends Controller
{
    public function index(): View
    {
        $records = LearnerCollaborativeProblemInvestigationAssessments::query()->with('user')->latest()->paginate(15);
        return view('modules.learner_collaborative_problem_investigation_assessments.index', compact('records'));
    }

    public function create(): View
    {
        return view('modules.learner_collaborative_problem_investigation_assessments.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['nullable', 'string', 'max:180'],
            'description' => ['nullable', 'string', 'max:10000'],
        ]);

        $validated['user_id'] = $request->user()->id;
        LearnerCollaborativeProblemInvestigationAssessments::create($validated);

        return redirect()->route('learner-collaborative-problem-investigation-assessments.index')
            ->with('success', 'Record created successfully.');
    }

    public function show(LearnerCollaborativeProblemInvestigationAssessments $record): View
    {
        return view('modules.learner_collaborative_problem_investigation_assessments.show', compact('record'));
    }
}
