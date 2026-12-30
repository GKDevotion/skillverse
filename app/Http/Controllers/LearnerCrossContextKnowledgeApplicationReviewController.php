<?php

namespace App\Http\Controllers;

use App\Models\LearnerCrossContextKnowledgeApplicationReview;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class LearnerCrossContextKnowledgeApplicationReviewController extends Controller
{
    public function index(): View
    {
        $records = LearnerCrossContextKnowledgeApplicationReview::query()->latest()->paginate(15);

        return view('modules.learner_cross_context_knowledge_application_review.index', compact('records'));
    }

    public function create(): View
    {
        return view('modules.learner_cross_context_knowledge_application_review.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:180'],
            'description' => ['nullable', 'string'],
        ]);

        $validated['user_id'] = $request->user()->id;
        $record = LearnerCrossContextKnowledgeApplicationReview::create($validated);

        return redirect()->route('learner-cross-context-knowledge-application-reviews.show', $record)->with('success', 'Record created successfully.');
    }

    public function show(LearnerCrossContextKnowledgeApplicationReview $record): View
    {
        return view('modules.learner_cross_context_knowledge_application_review.show', compact('record'));
    }
}
