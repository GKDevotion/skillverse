<?php

namespace App\Http\Controllers;

use App\Models\CourseAppliedPortfolioAchievementAssessment;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CourseAppliedPortfolioAchievementAssessmentController extends Controller
{
    public function index(): View
    {
        $records = CourseAppliedPortfolioAchievementAssessment::query()->latest()->paginate(15);

        return view('modules.course_applied_portfolio_achievement_assessment.index', compact('records'));
    }

    public function create(): View
    {
        return view('modules.course_applied_portfolio_achievement_assessment.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:180'],
            'description' => ['nullable', 'string'],
        ]);

        $validated['user_id'] = $request->user()->id;
        $record = CourseAppliedPortfolioAchievementAssessment::create($validated);

        return redirect()->route('course-applied-portfolio-achievement-assessments.show', $record)->with('success', 'Record created successfully.');
    }

    public function show(CourseAppliedPortfolioAchievementAssessment $record): View
    {
        return view('modules.course_applied_portfolio_achievement_assessment.show', compact('record'));
    }
}
