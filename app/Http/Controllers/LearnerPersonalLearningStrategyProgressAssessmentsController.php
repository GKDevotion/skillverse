<?php
namespace App\Http\Controllers;

use App\Models\LearnerPersonalLearningStrategyProgressAssessments;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class LearnerPersonalLearningStrategyProgressAssessmentsController extends Controller {
    public function index(): View {
        $records = LearnerPersonalLearningStrategyProgressAssessments::latest()->paginate(15);
        return view('modules.learner_personal_learning_strategy_progress_assessments.index', compact('records'));
    }

    public function create(): View {
        return view('modules.learner_personal_learning_strategy_progress_assessments.create');
    }

    public function store(Request $request): RedirectResponse {
        $validated = $request->validate([
            'title' => ['nullable', 'string', 'max:180'],
            'review_notes' => ['nullable', 'string'],
            'rating' => ['nullable', 'integer', 'between:1,5'],
            'status' => ['required', 'string', 'in:pending,in_progress,completed'],
        ]);

        $validated['user_id'] = $request->user()?->id;
        LearnerPersonalLearningStrategyProgressAssessments::create($validated);

        return redirect()->route('learner-personal-learning-strategy-progress-assessments.index')->with('success', 'Record created successfully.');
    }

    public function show(LearnerPersonalLearningStrategyProgressAssessments $record): View {
        return view('modules.learner_personal_learning_strategy_progress_assessments.show', compact('record'));
    }

    public function edit(LearnerPersonalLearningStrategyProgressAssessments $record): View {
        return view('modules.learner_personal_learning_strategy_progress_assessments.edit', compact('record'));
    }

    public function update(Request $request, LearnerPersonalLearningStrategyProgressAssessments $record): RedirectResponse {
        $validated = $request->validate([
            'title' => ['nullable', 'string', 'max:180'],
            'review_notes' => ['nullable', 'string'],
            'rating' => ['nullable', 'integer', 'between:1,5'],
            'status' => ['required', 'string', 'in:pending,in_progress,completed'],
        ]);

        $record->update($validated);
        return redirect()->route('learner-personal-learning-strategy-progress-assessments.index')->with('success', 'Record updated successfully.');
    }

    public function destroy(LearnerPersonalLearningStrategyProgressAssessments $record): RedirectResponse {
        $record->delete();
        return redirect()->route('learner-personal-learning-strategy-progress-assessments.index')->with('success', 'Record deleted successfully.');
    }
}
