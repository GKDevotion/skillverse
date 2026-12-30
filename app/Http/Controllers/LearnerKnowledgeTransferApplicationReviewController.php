<?php

namespace App\Http\Controllers;

use App\Models\LearnerKnowledgeTransferApplicationReview;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LearnerKnowledgeTransferApplicationReviewController extends Controller
{
    public function index()
    {
        $records = LearnerKnowledgeTransferApplicationReview::latest()->paginate(15);
        return view('modules.learner_knowledge_transfer_application_reviews.index', compact('records'));
    }

    public function create()
    {
        return view('modules.learner_knowledge_transfer_application_reviews.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:180'],
            'description' => ['nullable', 'string'],
        ]);

        LearnerKnowledgeTransferApplicationReview::create($validated + [
            'user_id' => Auth::id(),
            'status' => 'pending',
        ]);

        return redirect()->route('learner-knowledge-transfer-application-reviews.index')
            ->with('success', 'Record created successfully.');
    }

    public function show(LearnerKnowledgeTransferApplicationReview $record)
    {
        return view('modules.learner_knowledge_transfer_application_reviews.show', compact('record'));
    }
}
