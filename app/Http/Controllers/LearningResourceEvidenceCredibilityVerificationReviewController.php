<?php

namespace App\Http\Controllers;

use App\Models\LearningResourceEvidenceCredibilityVerificationReview;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class LearningResourceEvidenceCredibilityVerificationReviewController extends Controller
{
    public function index(): View
    {
        $records = LearningResourceEvidenceCredibilityVerificationReview::query()->latest()->paginate(15);

        return view('modules.learning_resource_evidence_credibility_verification_review.index', compact('records'));
    }

    public function create(): View
    {
        return view('modules.learning_resource_evidence_credibility_verification_review.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:180'],
            'description' => ['nullable', 'string'],
        ]);

        $validated['user_id'] = $request->user()->id;
        $record = LearningResourceEvidenceCredibilityVerificationReview::create($validated);

        return redirect()->route('learning-resource-evidence-credibility-verification-reviews.show', $record)->with('success', 'Record created successfully.');
    }

    public function show(LearningResourceEvidenceCredibilityVerificationReview $record): View
    {
        return view('modules.learning_resource_evidence_credibility_verification_review.show', compact('record'));
    }
}
