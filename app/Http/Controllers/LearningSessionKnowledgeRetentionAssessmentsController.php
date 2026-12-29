<?php

namespace App\Http\Controllers;

use App\Models\LearningSessionKnowledgeRetentionAssessments;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LearningSessionKnowledgeRetentionAssessmentsController extends Controller
{
    public function index()
    {
        $records = LearningSessionKnowledgeRetentionAssessments::where('user_id', Auth::id())->latest()->paginate(15);
        return view('modules/learning_session_knowledge_retention_assessments.index', compact('records'));
    }

    public function create()
    {
        return view('modules/learning_session_knowledge_retention_assessments.create');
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
        LearningSessionKnowledgeRetentionAssessments::create($data);

        return redirect()->route('sv.p775.index')->with('success', 'Record created successfully.');
    }

    public function show(LearningSessionKnowledgeRetentionAssessments $record)
    {
        abort_unless($record->user_id === Auth::id(), 403);
        return view('modules/learning_session_knowledge_retention_assessments.show', compact('record'));
    }

    public function edit(LearningSessionKnowledgeRetentionAssessments $record)
    {
        abort_unless($record->user_id === Auth::id(), 403);
        return view('modules/learning_session_knowledge_retention_assessments.edit', compact('record'));
    }

    public function update(Request $request, LearningSessionKnowledgeRetentionAssessments $record)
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

        return redirect()->route('sv.p775.index')->with('success', 'Record updated successfully.');
    }

    public function destroy(LearningSessionKnowledgeRetentionAssessments $record)
    {
        abort_unless($record->user_id === Auth::id(), 403);
        $record->delete();

        return redirect()->route('sv.p775.index')->with('success', 'Record deleted successfully.');
    }
}
