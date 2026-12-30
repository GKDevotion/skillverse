<?php

namespace App\Http\Controllers;

use App\Models\LearningResourceResearchLiteracyDevelopmentReviews;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class LearningResourceResearchLiteracyDevelopmentReviewsController extends Controller
{
    public function index(): View
    {
        $records = LearningResourceResearchLiteracyDevelopmentReviews::query()->with('user')->latest()->paginate(15);
        return view('modules.learning_resource_research_literacy_development_reviews.index', compact('records'));
    }

    public function create(): View
    {
        return view('modules.learning_resource_research_literacy_development_reviews.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['nullable', 'string', 'max:180'],
            'description' => ['nullable', 'string', 'max:10000'],
        ]);

        $validated['user_id'] = $request->user()->id;
        LearningResourceResearchLiteracyDevelopmentReviews::create($validated);

        return redirect()->route('learning-resource-research-literacy-development-reviews.index')
            ->with('success', 'Record created successfully.');
    }

    public function show(LearningResourceResearchLiteracyDevelopmentReviews $record): View
    {
        return view('modules.learning_resource_research_literacy_development_reviews.show', compact('record'));
    }
}
