<?php

namespace App\Http\Controllers;

use App\Models\CourseModuleProfessionalSkillReadinessReview;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CourseModuleProfessionalSkillReadinessReviewController extends Controller
{
    public function index()
    {
        $records = CourseModuleProfessionalSkillReadinessReview::latest()->paginate(15);
        return view('modules.course_module_professional_skill_readiness_reviews.index', compact('records'));
    }

    public function create()
    {
        return view('modules.course_module_professional_skill_readiness_reviews.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:180'],
            'description' => ['nullable', 'string'],
        ]);

        CourseModuleProfessionalSkillReadinessReview::create($validated + [
            'user_id' => Auth::id(),
            'status' => 'pending',
        ]);

        return redirect()->route('course-module-professional-skill-readiness-reviews.index')
            ->with('success', 'Record created successfully.');
    }

    public function show(CourseModuleProfessionalSkillReadinessReview $record)
    {
        return view('modules.course_module_professional_skill_readiness_reviews.show', compact('record'));
    }
}
