<?php

namespace App\Http\Controllers;

use App\Models\CourseInstructorLearnerEngagementQualityAssessment;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CourseInstructorLearnerEngagementQualityAssessmentController extends Controller
{
    public function index(): View
    {
        $records = CourseInstructorLearnerEngagementQualityAssessment::query()->latest()->paginate(15);

        return view('modules.course_instructor_learner_engagement_quality_assessment.index', compact('records'));
    }

    public function create(): View
    {
        return view('modules.course_instructor_learner_engagement_quality_assessment.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:180'],
            'description' => ['nullable', 'string'],
        ]);

        $validated['user_id'] = $request->user()->id;
        $record = CourseInstructorLearnerEngagementQualityAssessment::create($validated);

        return redirect()->route('course-instructor-learner-engagement-quality-assessments.show', $record)->with('success', 'Record created successfully.');
    }

    public function show(CourseInstructorLearnerEngagementQualityAssessment $record): View
    {
        return view('modules.course_instructor_learner_engagement_quality_assessment.show', compact('record'));
    }
}
