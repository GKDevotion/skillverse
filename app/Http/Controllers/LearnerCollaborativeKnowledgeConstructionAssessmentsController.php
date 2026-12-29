<?php

namespace App\Http\Controllers;

use App\Models\LearnerCollaborativeKnowledgeConstructionAssessments;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class LearnerCollaborativeKnowledgeConstructionAssessmentsController extends Controller
{
    public function index(): View
    {
        $records = LearnerCollaborativeKnowledgeConstructionAssessments::query()
            ->with('user')
            ->latest()
            ->paginate(15);

        return view('modules.learner_collaborative_knowledge_construction_assessments.index', compact('records'));
    }

    public function create(): View
    {
        return view('modules.learner_collaborative_knowledge_construction_assessments.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['nullable', 'string', 'max:180'],
            'description' => ['nullable', 'string', 'max:10000'],
        ]);

        $validated['user_id'] = $request->user()->id;
        LearnerCollaborativeKnowledgeConstructionAssessments::create($validated);

        return redirect()->route('learner-collaborative-knowledge-construction-assessments.index')
            ->with('success', 'Record created successfully.');
    }

    public function show(LearnerCollaborativeKnowledgeConstructionAssessments $record): View
    {
        return view('modules.learner_collaborative_knowledge_construction_assessments.show', compact('record'));
    }
}
