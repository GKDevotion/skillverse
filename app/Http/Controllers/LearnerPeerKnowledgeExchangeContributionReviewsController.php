<?php

namespace App\Http\Controllers;

use App\Models\LearnerPeerKnowledgeExchangeContributionReviews;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class LearnerPeerKnowledgeExchangeContributionReviewsController extends Controller
{
    public function index(): View
    {
        $records = LearnerPeerKnowledgeExchangeContributionReviews::query()->with('user')->latest()->paginate(15);

        return view('modules.learner_peer_knowledge_exchange_contribution_reviews.index', compact('records'));
    }

    public function create(): View
    {
        return view('modules.learner_peer_knowledge_exchange_contribution_reviews.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['nullable', 'string', 'max:180'],
            'description' => ['nullable', 'string', 'max:10000'],
        ]);

        $validated['user_id'] = $request->user()->id;
        LearnerPeerKnowledgeExchangeContributionReviews::create($validated);

        return redirect()->route('learner-peer-knowledge-exchange-contribution-reviews.index')
            ->with('success', 'Record created successfully.');
    }

    public function show(LearnerPeerKnowledgeExchangeContributionReviews $record): View
    {
        return view('modules.learner_peer_knowledge_exchange_contribution_reviews.show', compact('record'));
    }
}
