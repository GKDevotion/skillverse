<?php

namespace App\Http\Controllers;

use App\Models\LearnerSelfRegulatedGoalTrackingAssessment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LearnerSelfRegulatedGoalTrackingAssessmentController extends Controller
{
    public function index()
    {
        $records = LearnerSelfRegulatedGoalTrackingAssessment::latest()->paginate(15);
        return view('modules.learner_self_regulated_goal_tracking_assessments.index', compact('records'));
    }

    public function create()
    {
        return view('modules.learner_self_regulated_goal_tracking_assessments.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:180'],
            'description' => ['nullable', 'string'],
        ]);

        LearnerSelfRegulatedGoalTrackingAssessment::create($validated + [
            'user_id' => Auth::id(),
            'status' => 'pending',
        ]);

        return redirect()->route('learner-self-regulated-goal-tracking-assessments.index')
            ->with('success', 'Record created successfully.');
    }

    public function show(LearnerSelfRegulatedGoalTrackingAssessment $record)
    {
        return view('modules.learner_self_regulated_goal_tracking_assessments.show', compact('record'));
    }
}
