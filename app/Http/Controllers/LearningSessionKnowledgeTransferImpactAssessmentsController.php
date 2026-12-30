<?php

namespace App\Http\Controllers;

use App\Models\LearningSessionKnowledgeTransferImpactAssessments;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class LearningSessionKnowledgeTransferImpactAssessmentsController extends Controller
{
    public function index(): View
    {
        $records = LearningSessionKnowledgeTransferImpactAssessments::query()->with('user')->latest()->paginate(15);
        return view('modules.learning_session_knowledge_transfer_impact_assessments.index', compact('records'));
    }

    public function create(): View
    {
        return view('modules.learning_session_knowledge_transfer_impact_assessments.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['nullable', 'string', 'max:180'],
            'description' => ['nullable', 'string', 'max:10000'],
        ]);

        $validated['user_id'] = $request->user()->id;
        LearningSessionKnowledgeTransferImpactAssessments::create($validated);

        return redirect()->route('learning-session-knowledge-transfer-impact-assessments.index')
            ->with('success', 'Record created successfully.');
    }

    public function show(LearningSessionKnowledgeTransferImpactAssessments $record): View
    {
        return view('modules.learning_session_knowledge_transfer_impact_assessments.show', compact('record'));
    }
}
