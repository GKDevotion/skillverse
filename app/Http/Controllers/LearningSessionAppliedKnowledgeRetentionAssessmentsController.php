<?php

namespace App\Http\Controllers;

use App\Models\LearningSessionAppliedKnowledgeRetentionAssessments;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class LearningSessionAppliedKnowledgeRetentionAssessmentsController extends Controller
{
    public function index(): View
    {
        $records = LearningSessionAppliedKnowledgeRetentionAssessments::query()->with('user')->latest()->paginate(15);

        return view('modules.learning_session_applied_knowledge_retention_assessments.index', compact('records'));
    }

    public function create(): View
    {
        return view('modules.learning_session_applied_knowledge_retention_assessments.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['nullable', 'string', 'max:180'],
            'description' => ['nullable', 'string', 'max:10000'],
        ]);

        $validated['user_id'] = $request->user()->id;
        LearningSessionAppliedKnowledgeRetentionAssessments::create($validated);

        return redirect()->route('learning-session-applied-knowledge-retention-assessments.index')
            ->with('success', 'Record created successfully.');
    }

    public function show(LearningSessionAppliedKnowledgeRetentionAssessments $record): View
    {
        return view('modules.learning_session_applied_knowledge_retention_assessments.show', compact('record'));
    }
}
