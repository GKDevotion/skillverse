<?php
namespace App\Http\Controllers;

use App\Models\LearningSessionSkillApplicationReadinessAssessments;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class LearningSessionSkillApplicationReadinessAssessmentsController extends Controller {
    public function index(): View {
        $records = LearningSessionSkillApplicationReadinessAssessments::latest()->paginate(15);
        return view('modules.learning_session_skill_application_readiness_assessments.index', compact('records'));
    }

    public function create(): View {
        return view('modules.learning_session_skill_application_readiness_assessments.create');
    }

    public function store(Request $request): RedirectResponse {
        $validated = $request->validate([
            'title' => ['nullable', 'string', 'max:180'],
            'review_notes' => ['nullable', 'string'],
            'rating' => ['nullable', 'integer', 'between:1,5'],
            'status' => ['required', 'string', 'in:pending,in_progress,completed'],
        ]);

        $validated['user_id'] = $request->user()?->id;
        LearningSessionSkillApplicationReadinessAssessments::create($validated);

        return redirect()->route('learning-session-skill-application-readiness-assessments.index')->with('success', 'Record created successfully.');
    }

    public function show(LearningSessionSkillApplicationReadinessAssessments $record): View {
        return view('modules.learning_session_skill_application_readiness_assessments.show', compact('record'));
    }

    public function edit(LearningSessionSkillApplicationReadinessAssessments $record): View {
        return view('modules.learning_session_skill_application_readiness_assessments.edit', compact('record'));
    }

    public function update(Request $request, LearningSessionSkillApplicationReadinessAssessments $record): RedirectResponse {
        $validated = $request->validate([
            'title' => ['nullable', 'string', 'max:180'],
            'review_notes' => ['nullable', 'string'],
            'rating' => ['nullable', 'integer', 'between:1,5'],
            'status' => ['required', 'string', 'in:pending,in_progress,completed'],
        ]);

        $record->update($validated);
        return redirect()->route('learning-session-skill-application-readiness-assessments.index')->with('success', 'Record updated successfully.');
    }

    public function destroy(LearningSessionSkillApplicationReadinessAssessments $record): RedirectResponse {
        $record->delete();
        return redirect()->route('learning-session-skill-application-readiness-assessments.index')->with('success', 'Record deleted successfully.');
    }
}
