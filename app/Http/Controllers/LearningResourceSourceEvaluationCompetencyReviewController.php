<?php

namespace App\Http\Controllers;

use App\Models\LearningResourceSourceEvaluationCompetencyReview;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LearningResourceSourceEvaluationCompetencyReviewController extends Controller
{
    public function index()
    {
        $records = LearningResourceSourceEvaluationCompetencyReview::latest()->paginate(15);
        return view('modules.learning_resource_source_evaluation_competency_reviews.index', compact('records'));
    }

    public function create()
    {
        return view('modules.learning_resource_source_evaluation_competency_reviews.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:180'],
            'description' => ['nullable', 'string'],
        ]);

        LearningResourceSourceEvaluationCompetencyReview::create($validated + [
            'user_id' => Auth::id(),
            'status' => 'pending',
        ]);

        return redirect()->route('learning-resource-source-evaluation-competency-reviews.index')
            ->with('success', 'Record created successfully.');
    }

    public function show(LearningResourceSourceEvaluationCompetencyReview $record)
    {
        return view('modules.learning_resource_source_evaluation_competency_reviews.show', compact('record'));
    }
}
