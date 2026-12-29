<?php

namespace App\Http\Controllers;

use App\Models\LearnerKnowledgeRecallConsistencyAssessments;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LearnerKnowledgeRecallConsistencyAssessmentsController extends Controller
{
    public function index()
    {
        $records = LearnerKnowledgeRecallConsistencyAssessments::query()->where('user_id', Auth::id())->latest()->paginate(15);
        return view('modules.learner_knowledge_recall_consistency_assessments.index', compact('records'));
    }

    public function create()
    {
        return view('modules.learner_knowledge_recall_consistency_assessments.create');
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

        LearnerKnowledgeRecallConsistencyAssessments::create($validated + ['user_id' => Auth::id()]);
        return redirect()->route('sv.p716.index')->with('success', 'Record created successfully.');
    }

    public function show(LearnerKnowledgeRecallConsistencyAssessments $record)
    {
        abort_unless($record->user_id === Auth::id(), 403);
        return view('modules.learner_knowledge_recall_consistency_assessments.show', compact('record'));
    }

    public function edit(LearnerKnowledgeRecallConsistencyAssessments $record)
    {
        abort_unless($record->user_id === Auth::id(), 403);
        return view('modules.learner_knowledge_recall_consistency_assessments.edit', compact('record'));
    }

    public function update(Request $request, LearnerKnowledgeRecallConsistencyAssessments $record)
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
        return redirect()->route('sv.p716.index')->with('success', 'Record updated successfully.');
    }

    public function destroy(LearnerKnowledgeRecallConsistencyAssessments $record)
    {
        abort_unless($record->user_id === Auth::id(), 403);
        $record->delete();
        return redirect()->route('sv.p716.index')->with('success', 'Record moved to trash.');
    }
}
