<?php

namespace App\Http\Controllers;

use App\Models\CourseModuleWorkplaceScenarioReadinessReview;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CourseModuleWorkplaceScenarioReadinessReviewController extends Controller
{
    public function index(): View
    {
        $records = CourseModuleWorkplaceScenarioReadinessReview::query()->latest()->paginate(15);

        return view('modules.course_module_workplace_scenario_readiness_review.index', compact('records'));
    }

    public function create(): View
    {
        return view('modules.course_module_workplace_scenario_readiness_review.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:180'],
            'description' => ['nullable', 'string'],
        ]);

        $validated['user_id'] = $request->user()->id;
        $record = CourseModuleWorkplaceScenarioReadinessReview::create($validated);

        return redirect()->route('course-module-workplace-scenario-readiness-reviews.show', $record)->with('success', 'Record created successfully.');
    }

    public function show(CourseModuleWorkplaceScenarioReadinessReview $record): View
    {
        return view('modules.course_module_workplace_scenario_readiness_review.show', compact('record'));
    }
}
