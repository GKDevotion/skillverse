<?php

namespace App\Http\Controllers;

use App\Models\CourseInstructorFeedbackActionResolutionAssessment;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CourseInstructorFeedbackActionResolutionAssessmentController extends Controller
{
    public function index(): View
    {
        $records = CourseInstructorFeedbackActionResolutionAssessment::query()->latest()->paginate(15);

        return view('modules.course_instructor_feedback_action_resolution_assessment.index', compact('records'));
    }

    public function create(): View
    {
        return view('modules.course_instructor_feedback_action_resolution_assessment.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:180'],
            'description' => ['nullable', 'string'],
        ]);

        $validated['user_id'] = $request->user()->id;
        $record = CourseInstructorFeedbackActionResolutionAssessment::create($validated);

        return redirect()->route('course-instructor-feedback-action-resolution-assessments.show', $record)->with('success', 'Record created successfully.');
    }

    public function show(CourseInstructorFeedbackActionResolutionAssessment $record): View
    {
        return view('modules.course_instructor_feedback_action_resolution_assessment.show', compact('record'));
    }
}
