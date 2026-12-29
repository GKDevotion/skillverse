<?php
namespace App\Http\Controllers;

use App\Models\LearningActivityKnowledgeReinforcementReviews;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class LearningActivityKnowledgeReinforcementReviewsController extends Controller {
    public function index(): View {
        $records = LearningActivityKnowledgeReinforcementReviews::latest()->paginate(15);
        return view('modules.learning_activity_knowledge_reinforcement_reviews.index', compact('records'));
    }

    public function create(): View {
        return view('modules.learning_activity_knowledge_reinforcement_reviews.create');
    }

    public function store(Request $request): RedirectResponse {
        $validated = $request->validate([
            'title' => ['nullable', 'string', 'max:180'],
            'review_notes' => ['nullable', 'string'],
            'rating' => ['nullable', 'integer', 'between:1,5'],
            'status' => ['required', 'string', 'in:pending,in_progress,completed'],
        ]);

        $validated['user_id'] = $request->user()?->id;
        LearningActivityKnowledgeReinforcementReviews::create($validated);

        return redirect()->route('learning-activity-knowledge-reinforcement-reviews.index')->with('success', 'Record created successfully.');
    }

    public function show(LearningActivityKnowledgeReinforcementReviews $record): View {
        return view('modules.learning_activity_knowledge_reinforcement_reviews.show', compact('record'));
    }

    public function edit(LearningActivityKnowledgeReinforcementReviews $record): View {
        return view('modules.learning_activity_knowledge_reinforcement_reviews.edit', compact('record'));
    }

    public function update(Request $request, LearningActivityKnowledgeReinforcementReviews $record): RedirectResponse {
        $validated = $request->validate([
            'title' => ['nullable', 'string', 'max:180'],
            'review_notes' => ['nullable', 'string'],
            'rating' => ['nullable', 'integer', 'between:1,5'],
            'status' => ['required', 'string', 'in:pending,in_progress,completed'],
        ]);

        $record->update($validated);
        return redirect()->route('learning-activity-knowledge-reinforcement-reviews.index')->with('success', 'Record updated successfully.');
    }

    public function destroy(LearningActivityKnowledgeReinforcementReviews $record): RedirectResponse {
        $record->delete();
        return redirect()->route('learning-activity-knowledge-reinforcement-reviews.index')->with('success', 'Record deleted successfully.');
    }
}
