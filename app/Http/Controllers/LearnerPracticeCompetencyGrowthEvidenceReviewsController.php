<?php

namespace App\Http\Controllers;

use App\Models\LearnerPracticeCompetencyGrowthEvidenceReviews;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class LearnerPracticeCompetencyGrowthEvidenceReviewsController extends Controller
{
    public function index(): View
    {
        $records = LearnerPracticeCompetencyGrowthEvidenceReviews::query()->with('user')->latest()->paginate(15);
        return view('modules.learner_practice_competency_growth_evidence_reviews.index', compact('records'));
    }

    public function create(): View
    {
        return view('modules.learner_practice_competency_growth_evidence_reviews.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['nullable', 'string', 'max:180'],
            'description' => ['nullable', 'string', 'max:10000'],
        ]);

        $validated['user_id'] = $request->user()->id;
        LearnerPracticeCompetencyGrowthEvidenceReviews::create($validated);

        return redirect()->route('learner-practice-competency-growth-evidence-reviews.index')
            ->with('success', 'Record created successfully.');
    }

    public function show(LearnerPracticeCompetencyGrowthEvidenceReviews $record): View
    {
        return view('modules.learner_practice_competency_growth_evidence_reviews.show', compact('record'));
    }
}
