<?php

namespace App\Http\Controllers;

use App\Models\LearnerPracticeCompetencyGrowthEvidenceReview;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LearnerPracticeCompetencyGrowthEvidenceReviewController extends Controller
{
    public function index()
    {
        $records = LearnerPracticeCompetencyGrowthEvidenceReview::latest()->paginate(15);
        return view('modules.learner_practice_competency_growth_evidence_reviews.index', compact('records'));
    }

    public function create()
    {
        return view('modules.learner_practice_competency_growth_evidence_reviews.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:180'],
            'description' => ['nullable', 'string'],
        ]);

        LearnerPracticeCompetencyGrowthEvidenceReview::create($validated + [
            'user_id' => Auth::id(),
            'status' => 'pending',
        ]);

        return redirect()->route('learner-practice-competency-growth-evidence-reviews.index')
            ->with('success', 'Record created successfully.');
    }

    public function show(LearnerPracticeCompetencyGrowthEvidenceReview $record)
    {
        return view('modules.learner_practice_competency_growth_evidence_reviews.show', compact('record'));
    }
}
