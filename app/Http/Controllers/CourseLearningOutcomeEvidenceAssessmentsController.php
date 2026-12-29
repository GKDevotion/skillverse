<?php
namespace App\Http\Controllers;

use App\Models\CourseLearningOutcomeEvidenceAssessments;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class CourseLearningOutcomeEvidenceAssessmentsController extends Controller {
    public function index(): View {
        $records = CourseLearningOutcomeEvidenceAssessments::latest()->paginate(15);
        return view('modules.course_learning_outcome_evidence_assessments.index', compact('records'));
    }

    public function create(): View {
        return view('modules.course_learning_outcome_evidence_assessments.create');
    }

    public function store(Request $request): RedirectResponse {
        $validated = $request->validate([
            'title' => ['nullable', 'string', 'max:180'],
            'review_notes' => ['nullable', 'string'],
            'rating' => ['nullable', 'integer', 'between:1,5'],
            'status' => ['required', 'string', 'in:pending,in_progress,completed'],
        ]);

        $validated['user_id'] = $request->user()?->id;
        CourseLearningOutcomeEvidenceAssessments::create($validated);

        return redirect()->route('course-learning-outcome-evidence-assessments.index')->with('success', 'Record created successfully.');
    }

    public function show(CourseLearningOutcomeEvidenceAssessments $record): View {
        return view('modules.course_learning_outcome_evidence_assessments.show', compact('record'));
    }

    public function edit(CourseLearningOutcomeEvidenceAssessments $record): View {
        return view('modules.course_learning_outcome_evidence_assessments.edit', compact('record'));
    }

    public function update(Request $request, CourseLearningOutcomeEvidenceAssessments $record): RedirectResponse {
        $validated = $request->validate([
            'title' => ['nullable', 'string', 'max:180'],
            'review_notes' => ['nullable', 'string'],
            'rating' => ['nullable', 'integer', 'between:1,5'],
            'status' => ['required', 'string', 'in:pending,in_progress,completed'],
        ]);

        $record->update($validated);
        return redirect()->route('course-learning-outcome-evidence-assessments.index')->with('success', 'Record updated successfully.');
    }

    public function destroy(CourseLearningOutcomeEvidenceAssessments $record): RedirectResponse {
        $record->delete();
        return redirect()->route('course-learning-outcome-evidence-assessments.index')->with('success', 'Record deleted successfully.');
    }
}
