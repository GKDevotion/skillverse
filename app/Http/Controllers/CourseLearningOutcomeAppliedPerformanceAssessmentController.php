<?php

namespace App\Http\Controllers;

use App\Models\CourseLearningOutcomeAppliedPerformanceAssessment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CourseLearningOutcomeAppliedPerformanceAssessmentController extends Controller
{
    public function index()
    {
        $records = CourseLearningOutcomeAppliedPerformanceAssessment::latest()->paginate(15);
        return view('modules.course_learning_outcome_applied_performance_assessments.index', compact('records'));
    }

    public function create()
    {
        return view('modules.course_learning_outcome_applied_performance_assessments.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:180'],
            'description' => ['nullable', 'string'],
        ]);

        CourseLearningOutcomeAppliedPerformanceAssessment::create($validated + [
            'user_id' => Auth::id(),
            'status' => 'pending',
        ]);

        return redirect()->route('course-learning-outcome-applied-performance-assessments.index')
            ->with('success', 'Record created successfully.');
    }

    public function show(CourseLearningOutcomeAppliedPerformanceAssessment $record)
    {
        return view('modules.course_learning_outcome_applied_performance_assessments.show', compact('record'));
    }
}
