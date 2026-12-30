<?php

namespace App\Http\Controllers;

use App\Models\LearningActivityKnowledgeSynthesisEffectivenessReviews;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class LearningActivityKnowledgeSynthesisEffectivenessReviewsController extends Controller
{
    public function index(): View
    {
        $records = LearningActivityKnowledgeSynthesisEffectivenessReviews::query()->with('user')->latest()->paginate(15);
        return view('modules.learning_activity_knowledge_synthesis_effectiveness_reviews.index', compact('records'));
    }
    public function create(): View
    {
        return view('modules.learning_activity_knowledge_synthesis_effectiveness_reviews.create');
    }
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['nullable','string','max:180'],
            'description' => ['nullable','string','max:10000'],
        ]);
        $validated['user_id'] = $request->user()->id;
        LearningActivityKnowledgeSynthesisEffectivenessReviews::create($validated);
        return redirect()->route('learning-activity-knowledge-synthesis-effectiveness-reviews.index')->with('success','Record created successfully.');
    }
    public function show(LearningActivityKnowledgeSynthesisEffectivenessReviews $record): View
    {
        return view('modules.learning_activity_knowledge_synthesis_effectiveness_reviews.show', compact('record'));
    }
}
