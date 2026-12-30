<?php

namespace App\Http\Controllers;

use App\Models\CourseInstructorSupportQualityAssessment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CourseInstructorSupportQualityAssessmentController extends Controller
{
    public function index()
    {
        $records = CourseInstructorSupportQualityAssessment::latest()->paginate(15);
        return view('modules.course_instructor_support_quality_assessments.index', compact('records'));
    }

    public function create()
    {
        return view('modules.course_instructor_support_quality_assessments.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:180'],
            'description' => ['nullable', 'string'],
        ]);

        CourseInstructorSupportQualityAssessment::create($validated + [
            'user_id' => Auth::id(),
            'status' => 'pending',
        ]);

        return redirect()->route('course-instructor-support-quality-assessments.index')
            ->with('success', 'Record created successfully.');
    }

    public function show(CourseInstructorSupportQualityAssessment $record)
    {
        return view('modules.course_instructor_support_quality_assessments.show', compact('record'));
    }
}
