<?php

namespace App\Http\Controllers;

use App\Models\LearningResourceEvidenceBasedReasoningReviews;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class LearningResourceEvidenceBasedReasoningReviewsController extends Controller
{
    public function index(): View
    {
        $records = LearningResourceEvidenceBasedReasoningReviews::query()->with('user')->latest()->paginate(15);
        return view('modules.learning_resource_evidence_based_reasoning_reviews.index', compact('records'));
    }
    public function create(): View
    {
        return view('modules.learning_resource_evidence_based_reasoning_reviews.create');
    }
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['nullable','string','max:180'],
            'description' => ['nullable','string','max:10000'],
        ]);
        $validated['user_id'] = $request->user()->id;
        LearningResourceEvidenceBasedReasoningReviews::create($validated);
        return redirect()->route('learning-resource-evidence-based-reasoning-reviews.index')->with('success','Record created successfully.');
    }
    public function show(LearningResourceEvidenceBasedReasoningReviews $record): View
    {
        return view('modules.learning_resource_evidence_based_reasoning_reviews.show', compact('record'));
    }
}
