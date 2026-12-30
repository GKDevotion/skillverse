<?php

namespace App\Http\Controllers;

use App\Models\LearningSessionKnowledgeTransferImpactAssessment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LearningSessionKnowledgeTransferImpactAssessmentController extends Controller
{
    public function index()
    {
        $records = LearningSessionKnowledgeTransferImpactAssessment::latest()->paginate(15);
        return view('modules.learning_session_knowledge_transfer_impact_assessments.index', compact('records'));
    }

    public function create()
    {
        return view('modules.learning_session_knowledge_transfer_impact_assessments.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:180'],
            'description' => ['nullable', 'string'],
        ]);

        LearningSessionKnowledgeTransferImpactAssessment::create($validated + [
            'user_id' => Auth::id(),
            'status' => 'pending',
        ]);

        return redirect()->route('learning-session-knowledge-transfer-impact-assessments.index')
            ->with('success', 'Record created successfully.');
    }

    public function show(LearningSessionKnowledgeTransferImpactAssessment $record)
    {
        return view('modules.learning_session_knowledge_transfer_impact_assessments.show', compact('record'));
    }
}
