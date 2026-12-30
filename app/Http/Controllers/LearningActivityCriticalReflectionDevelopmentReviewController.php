<?php

namespace App\Http\Controllers;

use App\Models\LearningActivityCriticalReflectionDevelopmentReview;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LearningActivityCriticalReflectionDevelopmentReviewController extends Controller
{
    public function index()
    {
        $records = LearningActivityCriticalReflectionDevelopmentReview::latest()->paginate(15);
        return view('modules.learning_activity_critical_reflection_development_reviews.index', compact('records'));
    }

    public function create()
    {
        return view('modules.learning_activity_critical_reflection_development_reviews.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:180'],
            'description' => ['nullable', 'string'],
        ]);

        LearningActivityCriticalReflectionDevelopmentReview::create($validated + [
            'user_id' => Auth::id(),
            'status' => 'pending',
        ]);

        return redirect()->route('learning-activity-critical-reflection-development-reviews.index')
            ->with('success', 'Record created successfully.');
    }

    public function show(LearningActivityCriticalReflectionDevelopmentReview $record)
    {
        return view('modules.learning_activity_critical_reflection_development_reviews.show', compact('record'));
    }
}
