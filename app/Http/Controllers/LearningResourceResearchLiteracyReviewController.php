<?php

namespace App\Http\Controllers;

use App\Models\LearningResourceResearchLiteracyReview;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LearningResourceResearchLiteracyReviewController extends Controller
{
    public function index()
    {
        $records = LearningResourceResearchLiteracyReview::latest()->paginate(15);
        return view('modules.learning_resource_research_literacy_reviews.index', compact('records'));
    }

    public function create()
    {
        return view('modules.learning_resource_research_literacy_reviews.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:180'],
            'description' => ['nullable', 'string'],
        ]);

        LearningResourceResearchLiteracyReview::create($validated + [
            'user_id' => Auth::id(),
            'status' => 'pending',
        ]);

        return redirect()->route('learning-resource-research-literacy-reviews.index')
            ->with('success', 'Record created successfully.');
    }

    public function show(LearningResourceResearchLiteracyReview $record)
    {
        return view('modules.learning_resource_research_literacy_reviews.show', compact('record'));
    }
}
