<?php

namespace App\Http\Controllers;

use App\Models\LearnerPracticeImprovementOutcomeEvidenceReviews;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class LearnerPracticeImprovementOutcomeEvidenceReviewsController extends Controller
{
    public function index(): View
    {
        $records = LearnerPracticeImprovementOutcomeEvidenceReviews::query()->with('user')->latest()->paginate(15);
        return view('modules.learner_practice_improvement_outcome_evidence_reviews.index', compact('records'));
    }
    public function create(): View
    {
        return view('modules.learner_practice_improvement_outcome_evidence_reviews.create');
    }
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['nullable','string','max:180'],
            'description' => ['nullable','string','max:10000'],
        ]);
        $validated['user_id'] = $request->user()->id;
        LearnerPracticeImprovementOutcomeEvidenceReviews::create($validated);
        return redirect()->route('learner-practice-improvement-outcome-evidence-reviews.index')->with('success','Record created successfully.');
    }
    public function show(LearnerPracticeImprovementOutcomeEvidenceReviews $record): View
    {
        return view('modules.learner_practice_improvement_outcome_evidence_reviews.show', compact('record'));
    }
}
