<?php

namespace App\Http\Controllers;

use App\Models\LearningSessionRetentionFollowUpAssessment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LearningSessionRetentionFollowUpAssessmentController extends Controller
{
    public function index()
    {
        $records = LearningSessionRetentionFollowUpAssessment::latest()->paginate(15);
        return view('modules.learning_session_retention_follow_up_assessments.index', compact('records'));
    }

    public function create()
    {
        return view('modules.learning_session_retention_follow_up_assessments.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:180'],
            'description' => ['nullable', 'string'],
        ]);

        LearningSessionRetentionFollowUpAssessment::create($validated + [
            'user_id' => Auth::id(),
            'status' => 'pending',
        ]);

        return redirect()->route('learning-session-retention-follow-up-assessments.index')
            ->with('success', 'Record created successfully.');
    }

    public function show(LearningSessionRetentionFollowUpAssessment $record)
    {
        return view('modules.learning_session_retention_follow_up_assessments.show', compact('record'));
    }
}
