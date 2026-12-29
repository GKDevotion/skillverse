<?php

namespace App\Http\Controllers;

use App\Models\LearnerAdvancedConceptIntegrationReviews;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class LearnerAdvancedConceptIntegrationReviewsController extends Controller
{
    public function index(): View
    {
        $records = LearnerAdvancedConceptIntegrationReviews::query()
            ->with('user')
            ->latest()
            ->paginate(15);

        return view('modules.learner_advanced_concept_integration_reviews.index', compact('records'));
    }

    public function create(): View
    {
        return view('modules.learner_advanced_concept_integration_reviews.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['nullable', 'string', 'max:180'],
            'description' => ['nullable', 'string', 'max:10000'],
        ]);

        $validated['user_id'] = $request->user()->id;
        LearnerAdvancedConceptIntegrationReviews::create($validated);

        return redirect()->route('learner-advanced-concept-integration-reviews.index')
            ->with('success', 'Record created successfully.');
    }

    public function show(LearnerAdvancedConceptIntegrationReviews $record): View
    {
        return view('modules.learner_advanced_concept_integration_reviews.show', compact('record'));
    }
}
