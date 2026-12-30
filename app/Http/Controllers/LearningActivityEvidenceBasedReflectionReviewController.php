<?php

namespace App\Http\Controllers;

use App\Models\LearningActivityEvidenceBasedReflectionReview;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class LearningActivityEvidenceBasedReflectionReviewController extends Controller
{
    public function index(): View
    {
        $records = LearningActivityEvidenceBasedReflectionReview::query()->latest()->paginate(15);

        return view('modules.learning_activity_evidence_based_reflection_review.index', compact('records'));
    }

    public function create(): View
    {
        return view('modules.learning_activity_evidence_based_reflection_review.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:180'],
            'description' => ['nullable', 'string'],
        ]);

        $validated['user_id'] = $request->user()->id;
        $record = LearningActivityEvidenceBasedReflectionReview::create($validated);

        return redirect()->route('learning-activity-evidence-based-reflection-reviews.show', $record)->with('success', 'Record created successfully.');
    }

    public function show(LearningActivityEvidenceBasedReflectionReview $record): View
    {
        return view('modules.learning_activity_evidence_based_reflection_review.show', compact('record'));
    }
}
