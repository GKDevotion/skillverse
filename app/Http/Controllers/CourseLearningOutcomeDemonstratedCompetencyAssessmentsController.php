<?php

namespace App\Http\Controllers;

use App\Models\CourseLearningOutcomeDemonstratedCompetencyAssessments;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CourseLearningOutcomeDemonstratedCompetencyAssessmentsController extends Controller
{
    public function index(): View
    {
        $records = CourseLearningOutcomeDemonstratedCompetencyAssessments::query()->with('user')->latest()->paginate(15);
        return view('modules.course_learning_outcome_demonstrated_competency_assessments.index', compact('records'));
    }
    public function create(): View
    {
        return view('modules.course_learning_outcome_demonstrated_competency_assessments.create');
    }
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['nullable','string','max:180'],
            'description' => ['nullable','string','max:10000'],
        ]);
        $validated['user_id'] = $request->user()->id;
        CourseLearningOutcomeDemonstratedCompetencyAssessments::create($validated);
        return redirect()->route('course-learning-outcome-demonstrated-competency-assessments.index')->with('success','Record created successfully.');
    }
    public function show(CourseLearningOutcomeDemonstratedCompetencyAssessments $record): View
    {
        return view('modules.course_learning_outcome_demonstrated_competency_assessments.show', compact('record'));
    }
}
