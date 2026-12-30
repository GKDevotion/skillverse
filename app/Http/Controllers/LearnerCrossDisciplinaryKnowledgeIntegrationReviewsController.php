<?php

namespace App\Http\Controllers;

use App\Models\LearnerCrossDisciplinaryKnowledgeIntegrationReviews;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class LearnerCrossDisciplinaryKnowledgeIntegrationReviewsController extends Controller
{
    public function index(): View
    {
        $records = LearnerCrossDisciplinaryKnowledgeIntegrationReviews::query()->with('user')->latest()->paginate(15);

        return view('modules.learner_cross_disciplinary_knowledge_integration_reviews.index', compact('records'));
    }

    public function create(): View
    {
        return view('modules.learner_cross_disciplinary_knowledge_integration_reviews.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['nullable', 'string', 'max:180'],
            'description' => ['nullable', 'string', 'max:10000'],
        ]);

        $validated['user_id'] = $request->user()->id;
        LearnerCrossDisciplinaryKnowledgeIntegrationReviews::create($validated);

        return redirect()->route('learner-cross-disciplinary-knowledge-integration-reviews.index')
            ->with('success', 'Record created successfully.');
    }

    public function show(LearnerCrossDisciplinaryKnowledgeIntegrationReviews $record): View
    {
        return view('modules.learner_cross_disciplinary_knowledge_integration_reviews.show', compact('record'));
    }
}
