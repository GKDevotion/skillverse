<?php

namespace App\Http\Controllers;

use App\Models\CourseModuleOccupationalSkillApplicationReview;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CourseModuleOccupationalSkillApplicationReviewController extends Controller
{
    public function index()
    {
        $records = CourseModuleOccupationalSkillApplicationReview::latest()->paginate(15);
        return view('modules.course_module_occupational_skill_application_reviews.index', compact('records'));
    }

    public function create()
    {
        return view('modules.course_module_occupational_skill_application_reviews.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:180'],
            'description' => ['nullable', 'string'],
        ]);

        CourseModuleOccupationalSkillApplicationReview::create($validated + [
            'user_id' => Auth::id(),
            'status' => 'pending',
        ]);

        return redirect()->route('course-module-occupational-skill-application-reviews.index')
            ->with('success', 'Record created successfully.');
    }

    public function show(CourseModuleOccupationalSkillApplicationReview $record)
    {
        return view('modules.course_module_occupational_skill_application_reviews.show', compact('record'));
    }
}
