<?php

namespace App\Http\Controllers;

use App\Models\LearnerComplexConceptualReasoningApplicationReviews;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class LearnerComplexConceptualReasoningApplicationReviewsController extends Controller
{
    public function index(): View
    {
        $records = LearnerComplexConceptualReasoningApplicationReviews::query()->with('user')->latest()->paginate(15);
        return view('modules.learner_complex_conceptual_reasoning_application_reviews.index', compact('records'));
    }

    public function create(): View
    {
        return view('modules.learner_complex_conceptual_reasoning_application_reviews.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['nullable', 'string', 'max:180'],
            'description' => ['nullable', 'string', 'max:10000'],
        ]);

        $validated['user_id'] = $request->user()->id;
        LearnerComplexConceptualReasoningApplicationReviews::create($validated);

        return redirect()->route('learner-complex-conceptual-reasoning-application-reviews.index')
            ->with('success', 'Record created successfully.');
    }

    public function show(LearnerComplexConceptualReasoningApplicationReviews $record): View
    {
        return view('modules.learner_complex_conceptual_reasoning_application_reviews.show', compact('record'));
    }
}
