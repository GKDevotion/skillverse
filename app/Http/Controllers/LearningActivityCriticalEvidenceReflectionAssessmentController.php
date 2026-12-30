<?php

namespace App\Http\Controllers;

use App\Models\LearningActivityCriticalEvidenceReflectionAssessment;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class LearningActivityCriticalEvidenceReflectionAssessmentController extends Controller
{
    public function index(): View
    {
        $records = LearningActivityCriticalEvidenceReflectionAssessment::query()->latest()->paginate(15);

        return view('modules.learning_activity_critical_evidence_reflection_assessment.index', compact('records'));
    }

    public function create(): View
    {
        return view('modules.learning_activity_critical_evidence_reflection_assessment.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:180'],
            'description' => ['nullable', 'string'],
        ]);

        $validated['user_id'] = $request->user()->id;
        $record = LearningActivityCriticalEvidenceReflectionAssessment::create($validated);

        return redirect()->route('learning-activity-critical-evidence-reflection-assessments.show', $record)->with('success', 'Record created successfully.');
    }

    public function show(LearningActivityCriticalEvidenceReflectionAssessment $record): View
    {
        return view('modules.learning_activity_critical_evidence_reflection_assessment.show', compact('record'));
    }
}
