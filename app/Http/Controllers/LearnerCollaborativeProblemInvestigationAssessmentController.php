<?php

namespace App\Http\Controllers;

use App\Models\LearnerCollaborativeProblemInvestigationAssessment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LearnerCollaborativeProblemInvestigationAssessmentController extends Controller
{
    public function index()
    {
        $records = LearnerCollaborativeProblemInvestigationAssessment::latest()->paginate(15);
        return view('modules.learner_collaborative_problem_investigation_assessments.index', compact('records'));
    }

    public function create()
    {
        return view('modules.learner_collaborative_problem_investigation_assessments.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:180'],
            'description' => ['nullable', 'string'],
        ]);

        LearnerCollaborativeProblemInvestigationAssessment::create($validated + [
            'user_id' => Auth::id(),
            'status' => 'pending',
        ]);

        return redirect()->route('learner-collaborative-problem-investigation-assessments.index')
            ->with('success', 'Record created successfully.');
    }

    public function show(LearnerCollaborativeProblemInvestigationAssessment $record)
    {
        return view('modules.learner_collaborative_problem_investigation_assessments.show', compact('record'));
    }
}
