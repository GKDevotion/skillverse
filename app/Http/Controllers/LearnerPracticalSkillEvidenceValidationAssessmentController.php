<?php

namespace App\Http\Controllers;

use App\Models\LearnerPracticalSkillEvidenceValidationAssessment;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class LearnerPracticalSkillEvidenceValidationAssessmentController extends Controller
{
    public function index(): View
    {
        $records = LearnerPracticalSkillEvidenceValidationAssessment::query()->latest()->paginate(15);

        return view('modules.learner_practical_skill_evidence_validation_assessment.index', compact('records'));
    }

    public function create(): View
    {
        return view('modules.learner_practical_skill_evidence_validation_assessment.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:180'],
            'description' => ['nullable', 'string'],
        ]);

        $validated['user_id'] = $request->user()->id;
        $record = LearnerPracticalSkillEvidenceValidationAssessment::create($validated);

        return redirect()->route('learner-practical-skill-evidence-validation-assessments.show', $record)->with('success', 'Record created successfully.');
    }

    public function show(LearnerPracticalSkillEvidenceValidationAssessment $record): View
    {
        return view('modules.learner_practical_skill_evidence_validation_assessment.show', compact('record'));
    }
}
