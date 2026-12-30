<?php

namespace App\Http\Controllers;

use App\Models\CourseLearningExperienceEngagementEffectivenessAssessments;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CourseLearningExperienceEngagementEffectivenessAssessmentsController extends Controller
{
    public function index(): View
    {
        $records = CourseLearningExperienceEngagementEffectivenessAssessments::query()->with('user')->latest()->paginate(15);
        return view('modules.course_learning_experience_engagement_effectiveness_assessments.index', compact('records'));
    }
    public function create(): View
    {
        return view('modules.course_learning_experience_engagement_effectiveness_assessments.create');
    }
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['nullable','string','max:180'],
            'description' => ['nullable','string','max:10000'],
        ]);
        $validated['user_id'] = $request->user()->id;
        CourseLearningExperienceEngagementEffectivenessAssessments::create($validated);
        return redirect()->route('course-learning-experience-engagement-effectiveness-assessments.index')->with('success','Record created successfully.');
    }
    public function show(CourseLearningExperienceEngagementEffectivenessAssessments $record): View
    {
        return view('modules.course_learning_experience_engagement_effectiveness_assessments.show', compact('record'));
    }
}
