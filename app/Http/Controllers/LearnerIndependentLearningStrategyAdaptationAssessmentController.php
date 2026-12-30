<?php

namespace App\Http\Controllers;

use App\Models\LearnerIndependentLearningStrategyAdaptationAssessment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LearnerIndependentLearningStrategyAdaptationAssessmentController extends Controller
{
    public function index()
    {
        $records = LearnerIndependentLearningStrategyAdaptationAssessment::latest()->paginate(15);
        return view('modules.learner_independent_learning_strategy_adaptation_assessments.index', compact('records'));
    }

    public function create()
    {
        return view('modules.learner_independent_learning_strategy_adaptation_assessments.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:180'],
            'description' => ['nullable', 'string'],
        ]);

        LearnerIndependentLearningStrategyAdaptationAssessment::create($validated + [
            'user_id' => Auth::id(),
            'status' => 'pending',
        ]);

        return redirect()->route('learner-independent-learning-strategy-adaptation-assessments.index')
            ->with('success', 'Record created successfully.');
    }

    public function show(LearnerIndependentLearningStrategyAdaptationAssessment $record)
    {
        return view('modules.learner_independent_learning_strategy_adaptation_assessments.show', compact('record'));
    }
}
