<?php

namespace App\Http\Controllers;

use App\Models\LearningResourceAnalyticalReasoningDevelopmentAssessments;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class LearningResourceAnalyticalReasoningDevelopmentAssessmentsController extends Controller
{
    public function index(): View
    {
        $records = LearningResourceAnalyticalReasoningDevelopmentAssessments::query()->with('user')->latest()->paginate(15);

        return view('modules.learning_resource_analytical_reasoning_development_assessments.index', compact('records'));
    }

    public function create(): View
    {
        return view('modules.learning_resource_analytical_reasoning_development_assessments.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['nullable', 'string', 'max:180'],
            'description' => ['nullable', 'string', 'max:10000'],
        ]);

        $validated['user_id'] = $request->user()->id;
        LearningResourceAnalyticalReasoningDevelopmentAssessments::create($validated);

        return redirect()->route('learning-resource-analytical-reasoning-development-assessments.index')
            ->with('success', 'Record created successfully.');
    }

    public function show(LearningResourceAnalyticalReasoningDevelopmentAssessments $record): View
    {
        return view('modules.learning_resource_analytical_reasoning_development_assessments.show', compact('record'));
    }
}
