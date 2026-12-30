<?php

namespace App\Http\Controllers;

use App\Models\LearnerKnowledgeApplicationRetentionReview;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LearnerKnowledgeApplicationRetentionReviewController extends Controller
{
    public function index()
    {
        $records = LearnerKnowledgeApplicationRetentionReview::latest()->paginate(15);
        return view('modules.learner_knowledge_application_retention_reviews.index', compact('records'));
    }

    public function create()
    {
        return view('modules.learner_knowledge_application_retention_reviews.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:180'],
            'description' => ['nullable', 'string'],
        ]);

        LearnerKnowledgeApplicationRetentionReview::create($validated + [
            'user_id' => Auth::id(),
            'status' => 'pending',
        ]);

        return redirect()->route('learner-knowledge-application-retention-reviews.index')
            ->with('success', 'Record created successfully.');
    }

    public function show(LearnerKnowledgeApplicationRetentionReview $record)
    {
        return view('modules.learner_knowledge_application_retention_reviews.show', compact('record'));
    }
}
