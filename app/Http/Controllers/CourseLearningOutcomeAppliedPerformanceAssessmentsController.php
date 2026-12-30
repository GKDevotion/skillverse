<?php

namespace App\Http\Controllers;

use App\Models\CourseLearningOutcomeAppliedPerformanceAssessments;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CourseLearningOutcomeAppliedPerformanceAssessmentsController extends Controller
{
    public function index(): View
    {
        $records = CourseLearningOutcomeAppliedPerformanceAssessments::query()->with('user')->latest()->paginate(15);
        return view('modules.course_learning_outcome_applied_performance_assessments.index', compact('records'));
    }

    public function create(): View
    {
        return view('modules.course_learning_outcome_applied_performance_assessments.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['nullable', 'string', 'max:180'],
            'description' => ['nullable', 'string', 'max:10000'],
        ]);

        $validated['user_id'] = $request->user()->id;
        CourseLearningOutcomeAppliedPerformanceAssessments::create($validated);

        return redirect()->route('course-learning-outcome-applied-performance-assessments.index')
            ->with('success', 'Record created successfully.');
    }

    public function show(CourseLearningOutcomeAppliedPerformanceAssessments $record): View
    {
        return view('modules.course_learning_outcome_applied_performance_assessments.show', compact('record'));
    }
}
