<?php

namespace App\Http\Controllers;

use App\Models\CourseModuleProfessionalSkillReadinessReviews;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CourseModuleProfessionalSkillReadinessReviewsController extends Controller
{
    public function index(): View
    {
        $records = CourseModuleProfessionalSkillReadinessReviews::query()->with('user')->latest()->paginate(15);
        return view('modules.course_module_professional_skill_readiness_reviews.index', compact('records'));
    }

    public function create(): View
    {
        return view('modules.course_module_professional_skill_readiness_reviews.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['nullable', 'string', 'max:180'],
            'description' => ['nullable', 'string', 'max:10000'],
        ]);

        $validated['user_id'] = $request->user()->id;
        CourseModuleProfessionalSkillReadinessReviews::create($validated);

        return redirect()->route('course-module-professional-skill-readiness-reviews.index')
            ->with('success', 'Record created successfully.');
    }

    public function show(CourseModuleProfessionalSkillReadinessReviews $record): View
    {
        return view('modules.course_module_professional_skill_readiness_reviews.show', compact('record'));
    }
}
