<?php

namespace App\Http\Controllers;

use App\Models\LearningSessionLearnerSupportQualityAssessments;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LearningSessionLearnerSupportQualityAssessmentsController extends Controller
{
    public function index()
    {
        $records = LearningSessionLearnerSupportQualityAssessments::query()->where('user_id', Auth::id())->latest()->paginate(15);
        return view('modules.learning_session_learner_support_quality_assessments.index', compact('records'));
    }

    public function create()
    {
        return view('modules.learning_session_learner_support_quality_assessments.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:180'],
            'reference_code' => ['nullable', 'string', 'max:80'],
            'status' => ['required', 'in:draft,in_progress,completed,on_hold'],
            'review_date' => ['nullable', 'date'],
            'notes' => ['nullable', 'string', 'max:10000'],
        ]);

        LearningSessionLearnerSupportQualityAssessments::create($validated + ['user_id' => Auth::id()]);
        return redirect()->route('sv.p725.index')->with('success', 'Record created successfully.');
    }

    public function show(LearningSessionLearnerSupportQualityAssessments $record)
    {
        abort_unless($record->user_id === Auth::id(), 403);
        return view('modules.learning_session_learner_support_quality_assessments.show', compact('record'));
    }

    public function edit(LearningSessionLearnerSupportQualityAssessments $record)
    {
        abort_unless($record->user_id === Auth::id(), 403);
        return view('modules.learning_session_learner_support_quality_assessments.edit', compact('record'));
    }

    public function update(Request $request, LearningSessionLearnerSupportQualityAssessments $record)
    {
        abort_unless($record->user_id === Auth::id(), 403);
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:180'],
            'reference_code' => ['nullable', 'string', 'max:80'],
            'status' => ['required', 'in:draft,in_progress,completed,on_hold'],
            'review_date' => ['nullable', 'date'],
            'notes' => ['nullable', 'string', 'max:10000'],
        ]);

        $record->update($validated);
        return redirect()->route('sv.p725.index')->with('success', 'Record updated successfully.');
    }

    public function destroy(LearningSessionLearnerSupportQualityAssessments $record)
    {
        abort_unless($record->user_id === Auth::id(), 403);
        $record->delete();
        return redirect()->route('sv.p725.index')->with('success', 'Record moved to trash.');
    }
}
