<?php

namespace App\Http\Controllers;

use App\Models\LearnerAdvancedKnowledgeTransferApplicationReview;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class LearnerAdvancedKnowledgeTransferApplicationReviewController extends Controller
{
    public function index(): View
    {
        $records = LearnerAdvancedKnowledgeTransferApplicationReview::query()->latest()->paginate(15);

        return view('modules.learner_advanced_knowledge_transfer_application_review.index', compact('records'));
    }

    public function create(): View
    {
        return view('modules.learner_advanced_knowledge_transfer_application_review.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:180'],
            'description' => ['nullable', 'string'],
        ]);

        $validated['user_id'] = $request->user()->id;
        $record = LearnerAdvancedKnowledgeTransferApplicationReview::create($validated);

        return redirect()->route('learner-advanced-knowledge-transfer-application-reviews.show', $record)->with('success', 'Record created successfully.');
    }

    public function show(LearnerAdvancedKnowledgeTransferApplicationReview $record): View
    {
        return view('modules.learner_advanced_knowledge_transfer_application_review.show', compact('record'));
    }
}
