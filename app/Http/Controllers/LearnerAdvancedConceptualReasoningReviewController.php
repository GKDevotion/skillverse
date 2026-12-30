<?php

namespace App\Http\Controllers;

use App\Models\LearnerAdvancedConceptualReasoningReview;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LearnerAdvancedConceptualReasoningReviewController extends Controller
{
    public function index()
    {
        $records = LearnerAdvancedConceptualReasoningReview::latest()->paginate(15);
        return view('modules.learner_advanced_conceptual_reasoning_reviews.index', compact('records'));
    }

    public function create()
    {
        return view('modules.learner_advanced_conceptual_reasoning_reviews.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:180'],
            'description' => ['nullable', 'string'],
        ]);

        LearnerAdvancedConceptualReasoningReview::create($validated + [
            'user_id' => Auth::id(),
            'status' => 'pending',
        ]);

        return redirect()->route('learner-advanced-conceptual-reasoning-reviews.index')
            ->with('success', 'Record created successfully.');
    }

    public function show(LearnerAdvancedConceptualReasoningReview $record)
    {
        return view('modules.learner_advanced_conceptual_reasoning_reviews.show', compact('record'));
    }
}
