<?php

namespace App\Http\Controllers;

use App\Models\LearnerIndependentLearningReflectionQualityAssessments;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class LearnerIndependentLearningReflectionQualityAssessmentsController extends Controller
{
    public function index(): View
    {
        $records = LearnerIndependentLearningReflectionQualityAssessments::query()->with('user')->latest()->paginate(15);
        return view('modules.learner_independent_learning_reflection_quality_assessments.index', compact('records'));
    }
    public function create(): View
    {
        return view('modules.learner_independent_learning_reflection_quality_assessments.create');
    }
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['nullable','string','max:180'],
            'description' => ['nullable','string','max:10000'],
        ]);
        $validated['user_id'] = $request->user()->id;
        LearnerIndependentLearningReflectionQualityAssessments::create($validated);
        return redirect()->route('learner-independent-learning-reflection-quality-assessments.index')->with('success','Record created successfully.');
    }
    public function show(LearnerIndependentLearningReflectionQualityAssessments $record): View
    {
        return view('modules.learner_independent_learning_reflection_quality_assessments.show', compact('record'));
    }
}
