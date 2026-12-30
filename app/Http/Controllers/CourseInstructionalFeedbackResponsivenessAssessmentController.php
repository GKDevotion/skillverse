<?php

namespace App\Http\Controllers;

use App\Models\CourseInstructionalFeedbackResponsivenessAssessment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CourseInstructionalFeedbackResponsivenessAssessmentController extends Controller
{
    public function index()
    {
        $records = CourseInstructionalFeedbackResponsivenessAssessment::latest()->paginate(15);
        return view('modules.course_instructional_feedback_responsiveness_assessments.index', compact('records'));
    }

    public function create()
    {
        return view('modules.course_instructional_feedback_responsiveness_assessments.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:180'],
            'description' => ['nullable', 'string'],
        ]);

        CourseInstructionalFeedbackResponsivenessAssessment::create($validated + [
            'user_id' => Auth::id(),
            'status' => 'pending',
        ]);

        return redirect()->route('course-instructional-feedback-responsiveness-assessments.index')
            ->with('success', 'Record created successfully.');
    }

    public function show(CourseInstructionalFeedbackResponsivenessAssessment $record)
    {
        return view('modules.course_instructional_feedback_responsiveness_assessments.show', compact('record'));
    }
}
