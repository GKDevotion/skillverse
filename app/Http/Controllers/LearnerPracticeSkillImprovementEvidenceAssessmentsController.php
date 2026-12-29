<?php

namespace App\Http\Controllers;

use App\Models\LearnerPracticeSkillImprovementEvidenceAssessments;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class LearnerPracticeSkillImprovementEvidenceAssessmentsController extends Controller
{
    public function index(): View
    {
        $records = LearnerPracticeSkillImprovementEvidenceAssessments::query()
            ->with('user')
            ->latest()
            ->paginate(15);

        return view('modules.learner_practice_skill_improvement_evidence_assessments.index', compact('records'));
    }

    public function create(): View
    {
        return view('modules.learner_practice_skill_improvement_evidence_assessments.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['nullable', 'string', 'max:180'],
            'description' => ['nullable', 'string', 'max:10000'],
        ]);

        $validated['user_id'] = $request->user()->id;
        LearnerPracticeSkillImprovementEvidenceAssessments::create($validated);

        return redirect()->route('learner-practice-skill-improvement-evidence-assessments.index')
            ->with('success', 'Record created successfully.');
    }

    public function show(LearnerPracticeSkillImprovementEvidenceAssessments $record): View
    {
        return view('modules.learner_practice_skill_improvement_evidence_assessments.show', compact('record'));
    }
}
