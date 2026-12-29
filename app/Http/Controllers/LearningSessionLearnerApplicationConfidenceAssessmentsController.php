<?php

namespace App\Http\Controllers;

use App\Models\LearningSessionLearnerApplicationConfidenceAssessments;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LearningSessionLearnerApplicationConfidenceAssessmentsController extends Controller
{
    public function index()
    {
        $records = LearningSessionLearnerApplicationConfidenceAssessments::where('user_id', Auth::id())->latest()->paginate(15);
        return view('modules/learning_session_learner_application_confidence_assessments.index', compact('records'));
    }

    public function create()
    {
        return view('modules/learning_session_learner_application_confidence_assessments.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:180'],
            'reference_code' => ['nullable', 'string', 'max:80'],
            'status' => ['required', 'in:pending,in_progress,completed'],
            'review_date' => ['nullable', 'date'],
            'notes' => ['nullable', 'string', 'max:10000'],
        ]);
        $data['user_id'] = Auth::id();
        LearningSessionLearnerApplicationConfidenceAssessments::create($data);

        return redirect()->route('sv.p765.index')->with('success', 'Record created successfully.');
    }

    public function show(LearningSessionLearnerApplicationConfidenceAssessments $record)
    {
        abort_unless($record->user_id === Auth::id(), 403);
        return view('modules/learning_session_learner_application_confidence_assessments.show', compact('record'));
    }

    public function edit(LearningSessionLearnerApplicationConfidenceAssessments $record)
    {
        abort_unless($record->user_id === Auth::id(), 403);
        return view('modules/learning_session_learner_application_confidence_assessments.edit', compact('record'));
    }

    public function update(Request $request, LearningSessionLearnerApplicationConfidenceAssessments $record)
    {
        abort_unless($record->user_id === Auth::id(), 403);
        $data = $request->validate([
            'title' => ['required', 'string', 'max:180'],
            'reference_code' => ['nullable', 'string', 'max:80'],
            'status' => ['required', 'in:pending,in_progress,completed'],
            'review_date' => ['nullable', 'date'],
            'notes' => ['nullable', 'string', 'max:10000'],
        ]);
        $record->update($data);

        return redirect()->route('sv.p765.index')->with('success', 'Record updated successfully.');
    }

    public function destroy(LearningSessionLearnerApplicationConfidenceAssessments $record)
    {
        abort_unless($record->user_id === Auth::id(), 403);
        $record->delete();

        return redirect()->route('sv.p765.index')->with('success', 'Record deleted successfully.');
    }
}
