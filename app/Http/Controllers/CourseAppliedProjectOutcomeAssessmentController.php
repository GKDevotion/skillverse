<?php

namespace App\Http\Controllers;

use App\Models\CourseAppliedProjectOutcomeAssessment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CourseAppliedProjectOutcomeAssessmentController extends Controller
{
    public function index()
    {
        $records = CourseAppliedProjectOutcomeAssessment::latest()->paginate(15);
        return view('modules.course_applied_project_outcome_assessments.index', compact('records'));
    }

    public function create()
    {
        return view('modules.course_applied_project_outcome_assessments.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:180'],
            'description' => ['nullable', 'string'],
        ]);

        CourseAppliedProjectOutcomeAssessment::create($validated + [
            'user_id' => Auth::id(),
            'status' => 'pending',
        ]);

        return redirect()->route('course-applied-project-outcome-assessments.index')
            ->with('success', 'Record created successfully.');
    }

    public function show(CourseAppliedProjectOutcomeAssessment $record)
    {
        return view('modules.course_applied_project_outcome_assessments.show', compact('record'));
    }
}
