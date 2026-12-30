<?php

namespace App\Http\Controllers;

use App\Models\LearningSessionPostTrainingApplicationAssessment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LearningSessionPostTrainingApplicationAssessmentController extends Controller
{
    public function index()
    {
        $records = LearningSessionPostTrainingApplicationAssessment::latest()->paginate(15);
        return view('modules.learning_session_post_training_application_assessments.index', compact('records'));
    }

    public function create()
    {
        return view('modules.learning_session_post_training_application_assessments.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:180'],
            'description' => ['nullable', 'string'],
        ]);

        LearningSessionPostTrainingApplicationAssessment::create($validated + [
            'user_id' => Auth::id(),
            'status' => 'pending',
        ]);

        return redirect()->route('learning-session-post-training-application-assessments.index')
            ->with('success', 'Record created successfully.');
    }

    public function show(LearningSessionPostTrainingApplicationAssessment $record)
    {
        return view('modules.learning_session_post_training_application_assessments.show', compact('record'));
    }
}
