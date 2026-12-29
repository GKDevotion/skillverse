<?php

namespace App\Http\Controllers;

use App\Models\LearningSessionKnowledgeApplicationEffectivenessReviews;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class LearningSessionKnowledgeApplicationEffectivenessReviewsController extends Controller
{
    public function index(): View
    {
        $records = LearningSessionKnowledgeApplicationEffectivenessReviews::query()
            ->with('user')
            ->latest()
            ->paginate(15);

        return view('modules.learning_session_knowledge_application_effectiveness_reviews.index', compact('records'));
    }

    public function create(): View
    {
        return view('modules.learning_session_knowledge_application_effectiveness_reviews.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['nullable', 'string', 'max:180'],
            'description' => ['nullable', 'string', 'max:10000'],
        ]);

        $validated['user_id'] = $request->user()->id;
        LearningSessionKnowledgeApplicationEffectivenessReviews::create($validated);

        return redirect()->route('learning-session-knowledge-application-effectiveness-reviews.index')
            ->with('success', 'Record created successfully.');
    }

    public function show(LearningSessionKnowledgeApplicationEffectivenessReviews $record): View
    {
        return view('modules.learning_session_knowledge_application_effectiveness_reviews.show', compact('record'));
    }
}
