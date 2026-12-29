<?php
namespace App\Http\Controllers;

use App\Models\LearnerKnowledgeApplicationDepthAssessments;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class LearnerKnowledgeApplicationDepthAssessmentsController extends Controller {
    public function index(): View {
        $records = LearnerKnowledgeApplicationDepthAssessments::latest()->paginate(15);
        return view('modules.learner_knowledge_application_depth_assessments.index', compact('records'));
    }

    public function create(): View {
        return view('modules.learner_knowledge_application_depth_assessments.create');
    }

    public function store(Request $request): RedirectResponse {
        $validated = $request->validate([
            'title' => ['nullable', 'string', 'max:180'],
            'review_notes' => ['nullable', 'string'],
            'rating' => ['nullable', 'integer', 'between:1,5'],
            'status' => ['required', 'string', 'in:pending,in_progress,completed'],
        ]);

        $validated['user_id'] = $request->user()?->id;
        LearnerKnowledgeApplicationDepthAssessments::create($validated);

        return redirect()->route('learner-knowledge-application-depth-assessments.index')->with('success', 'Record created successfully.');
    }

    public function show(LearnerKnowledgeApplicationDepthAssessments $record): View {
        return view('modules.learner_knowledge_application_depth_assessments.show', compact('record'));
    }

    public function edit(LearnerKnowledgeApplicationDepthAssessments $record): View {
        return view('modules.learner_knowledge_application_depth_assessments.edit', compact('record'));
    }

    public function update(Request $request, LearnerKnowledgeApplicationDepthAssessments $record): RedirectResponse {
        $validated = $request->validate([
            'title' => ['nullable', 'string', 'max:180'],
            'review_notes' => ['nullable', 'string'],
            'rating' => ['nullable', 'integer', 'between:1,5'],
            'status' => ['required', 'string', 'in:pending,in_progress,completed'],
        ]);

        $record->update($validated);
        return redirect()->route('learner-knowledge-application-depth-assessments.index')->with('success', 'Record updated successfully.');
    }

    public function destroy(LearnerKnowledgeApplicationDepthAssessments $record): RedirectResponse {
        $record->delete();
        return redirect()->route('learner-knowledge-application-depth-assessments.index')->with('success', 'Record deleted successfully.');
    }
}
