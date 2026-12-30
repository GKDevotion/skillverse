<?php

namespace App\Http\Controllers;

use App\Models\LearnerGroupProjectCollaborationEffectivenessAssessment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LearnerGroupProjectCollaborationEffectivenessAssessmentController extends Controller
{
    public function index()
    {
        $records = LearnerGroupProjectCollaborationEffectivenessAssessment::latest()->paginate(15);
        return view('modules.learner_group_project_collaboration_effectiveness_assessments.index', compact('records'));
    }

    public function create()
    {
        return view('modules.learner_group_project_collaboration_effectiveness_assessments.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:180'],
            'description' => ['nullable', 'string'],
        ]);

        LearnerGroupProjectCollaborationEffectivenessAssessment::create($validated + [
            'user_id' => Auth::id(),
            'status' => 'pending',
        ]);

        return redirect()->route('learner-group-project-collaboration-effectiveness-assessments.index')
            ->with('success', 'Record created successfully.');
    }

    public function show(LearnerGroupProjectCollaborationEffectivenessAssessment $record)
    {
        return view('modules.learner_group_project_collaboration_effectiveness_assessments.show', compact('record'));
    }
}
