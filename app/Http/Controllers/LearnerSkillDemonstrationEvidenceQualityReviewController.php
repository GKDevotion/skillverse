<?php

namespace App\Http\Controllers;

use App\Models\LearnerSkillDemonstrationEvidenceQualityReview;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class LearnerSkillDemonstrationEvidenceQualityReviewController extends Controller
{
    public function index(): View
    {
        $records = LearnerSkillDemonstrationEvidenceQualityReview::query()->latest()->paginate(15);

        return view('modules.learner_skill_demonstration_evidence_quality_review.index', compact('records'));
    }

    public function create(): View
    {
        return view('modules.learner_skill_demonstration_evidence_quality_review.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:180'],
            'description' => ['nullable', 'string'],
        ]);

        $validated['user_id'] = $request->user()->id;
        $record = LearnerSkillDemonstrationEvidenceQualityReview::create($validated);

        return redirect()->route('learner-skill-demonstration-evidence-quality-reviews.show', $record)->with('success', 'Record created successfully.');
    }

    public function show(LearnerSkillDemonstrationEvidenceQualityReview $record): View
    {
        return view('modules.learner_skill_demonstration_evidence_quality_review.show', compact('record'));
    }
}
