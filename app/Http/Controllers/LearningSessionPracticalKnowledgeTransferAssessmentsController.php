<?php

namespace App\Http\Controllers;

use App\Models\LearningSessionPracticalKnowledgeTransferAssessments;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class LearningSessionPracticalKnowledgeTransferAssessmentsController extends Controller
{
    public function index(): View
    {
        $records = LearningSessionPracticalKnowledgeTransferAssessments::query()->with('user')->latest()->paginate(15);
        return view('modules.learning_session_practical_knowledge_transfer_assessments.index', compact('records'));
    }
    public function create(): View
    {
        return view('modules.learning_session_practical_knowledge_transfer_assessments.create');
    }
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['nullable','string','max:180'],
            'description' => ['nullable','string','max:10000'],
        ]);
        $validated['user_id'] = $request->user()->id;
        LearningSessionPracticalKnowledgeTransferAssessments::create($validated);
        return redirect()->route('learning-session-practical-knowledge-transfer-assessments.index')->with('success','Record created successfully.');
    }
    public function show(LearningSessionPracticalKnowledgeTransferAssessments $record): View
    {
        return view('modules.learning_session_practical_knowledge_transfer_assessments.show', compact('record'));
    }
}
