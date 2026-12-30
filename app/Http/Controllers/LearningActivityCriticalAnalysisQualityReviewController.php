<?php

namespace App\Http\Controllers;

use App\Models\LearningActivityCriticalAnalysisQualityReview;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LearningActivityCriticalAnalysisQualityReviewController extends Controller
{
    public function index()
    {
        $records = LearningActivityCriticalAnalysisQualityReview::latest()->paginate(15);
        return view('modules.learning_activity_critical_analysis_quality_reviews.index', compact('records'));
    }

    public function create()
    {
        return view('modules.learning_activity_critical_analysis_quality_reviews.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:180'],
            'description' => ['nullable', 'string'],
        ]);

        LearningActivityCriticalAnalysisQualityReview::create($validated + [
            'user_id' => Auth::id(),
            'status' => 'pending',
        ]);

        return redirect()->route('learning-activity-critical-analysis-quality-reviews.index')
            ->with('success', 'Record created successfully.');
    }

    public function show(LearningActivityCriticalAnalysisQualityReview $record)
    {
        return view('modules.learning_activity_critical_analysis_quality_reviews.show', compact('record'));
    }
}
