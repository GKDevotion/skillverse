<?php

namespace App\Http\Controllers;

use App\Models\CoursePracticalAssignmentAchievementAssessment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CoursePracticalAssignmentAchievementAssessmentController extends Controller
{
    public function index()
    {
        $records = CoursePracticalAssignmentAchievementAssessment::latest()->paginate(15);
        return view('modules.course_practical_assignment_achievement_assessments.index', compact('records'));
    }

    public function create()
    {
        return view('modules.course_practical_assignment_achievement_assessments.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:180'],
            'description' => ['nullable', 'string'],
        ]);

        CoursePracticalAssignmentAchievementAssessment::create($validated + [
            'user_id' => Auth::id(),
            'status' => 'pending',
        ]);

        return redirect()->route('course-practical-assignment-achievement-assessments.index')
            ->with('success', 'Record created successfully.');
    }

    public function show(CoursePracticalAssignmentAchievementAssessment $record)
    {
        return view('modules.course_practical_assignment_achievement_assessments.show', compact('record'));
    }
}
