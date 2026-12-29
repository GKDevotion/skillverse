<?php
namespace App\Http\Controllers;

use App\Models\LearningResourceIndependentUsefulnessAssessments;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class LearningResourceIndependentUsefulnessAssessmentsController extends Controller {
    public function index(): View {
        $records = LearningResourceIndependentUsefulnessAssessments::latest()->paginate(15);
        return view('modules.learning_resource_independent_usefulness_assessments.index', compact('records'));
    }

    public function create(): View {
        return view('modules.learning_resource_independent_usefulness_assessments.create');
    }

    public function store(Request $request): RedirectResponse {
        $validated = $request->validate([
            'title' => ['nullable', 'string', 'max:180'],
            'review_notes' => ['nullable', 'string'],
            'rating' => ['nullable', 'integer', 'between:1,5'],
            'status' => ['required', 'string', 'in:pending,in_progress,completed'],
        ]);

        $validated['user_id'] = $request->user()?->id;
        LearningResourceIndependentUsefulnessAssessments::create($validated);

        return redirect()->route('learning-resource-independent-usefulness-assessments.index')->with('success', 'Record created successfully.');
    }

    public function show(LearningResourceIndependentUsefulnessAssessments $record): View {
        return view('modules.learning_resource_independent_usefulness_assessments.show', compact('record'));
    }

    public function edit(LearningResourceIndependentUsefulnessAssessments $record): View {
        return view('modules.learning_resource_independent_usefulness_assessments.edit', compact('record'));
    }

    public function update(Request $request, LearningResourceIndependentUsefulnessAssessments $record): RedirectResponse {
        $validated = $request->validate([
            'title' => ['nullable', 'string', 'max:180'],
            'review_notes' => ['nullable', 'string'],
            'rating' => ['nullable', 'integer', 'between:1,5'],
            'status' => ['required', 'string', 'in:pending,in_progress,completed'],
        ]);

        $record->update($validated);
        return redirect()->route('learning-resource-independent-usefulness-assessments.index')->with('success', 'Record updated successfully.');
    }

    public function destroy(LearningResourceIndependentUsefulnessAssessments $record): RedirectResponse {
        $record->delete();
        return redirect()->route('learning-resource-independent-usefulness-assessments.index')->with('success', 'Record deleted successfully.');
    }
}
