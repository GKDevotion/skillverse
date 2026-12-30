<?php

namespace App\Http\Controllers;

use App\Models\LearnerPersonalLearningMilestoneAssessment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LearnerPersonalLearningMilestoneAssessmentController extends Controller
{
    public function index()
    {
        $records = LearnerPersonalLearningMilestoneAssessment::latest()->paginate(15);
        return view('modules.learner_personal_learning_milestone_assessments.index', compact('records'));
    }

    public function create()
    {
        return view('modules.learner_personal_learning_milestone_assessments.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:180'],
            'description' => ['nullable', 'string'],
        ]);

        LearnerPersonalLearningMilestoneAssessment::create($validated + [
            'user_id' => Auth::id(),
            'status' => 'pending',
        ]);

        return redirect()->route('learner-personal-learning-milestone-assessments.index')
            ->with('success', 'Record created successfully.');
    }

    public function show(LearnerPersonalLearningMilestoneAssessment $record)
    {
        return view('modules.learner_personal_learning_milestone_assessments.show', compact('record'));
    }
}
