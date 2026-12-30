<?php

namespace App\Http\Controllers;

use App\Models\LearnerCollaborativeCaseStudyContributionAssessment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LearnerCollaborativeCaseStudyContributionAssessmentController extends Controller
{
    public function index()
    {
        $records = LearnerCollaborativeCaseStudyContributionAssessment::latest()->paginate(15);
        return view('modules.learner_collaborative_case_study_contribution_assessments.index', compact('records'));
    }

    public function create()
    {
        return view('modules.learner_collaborative_case_study_contribution_assessments.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:180'],
            'description' => ['nullable', 'string'],
        ]);

        LearnerCollaborativeCaseStudyContributionAssessment::create($validated + [
            'user_id' => Auth::id(),
            'status' => 'pending',
        ]);

        return redirect()->route('learner-collaborative-case-study-contribution-assessments.index')
            ->with('success', 'Record created successfully.');
    }

    public function show(LearnerCollaborativeCaseStudyContributionAssessment $record)
    {
        return view('modules.learner_collaborative_case_study_contribution_assessments.show', compact('record'));
    }
}
