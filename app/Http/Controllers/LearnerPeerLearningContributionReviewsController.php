<?php

namespace App\Http\Controllers;

use App\Models\LearnerPeerLearningContributionReviews;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LearnerPeerLearningContributionReviewsController extends Controller
{
    public function index()
    {
        $records = LearnerPeerLearningContributionReviews::where('user_id', Auth::id())->latest()->paginate(15);
        return view('modules/learner_peer_learning_contribution_reviews.index', compact('records'));
    }

    public function create()
    {
        return view('modules/learner_peer_learning_contribution_reviews.create');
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
        LearnerPeerLearningContributionReviews::create($data);

        return redirect()->route('sv.p749.index')->with('success', 'Record created successfully.');
    }

    public function show(LearnerPeerLearningContributionReviews $record)
    {
        abort_unless($record->user_id === Auth::id(), 403);
        return view('modules/learner_peer_learning_contribution_reviews.show', compact('record'));
    }

    public function edit(LearnerPeerLearningContributionReviews $record)
    {
        abort_unless($record->user_id === Auth::id(), 403);
        return view('modules/learner_peer_learning_contribution_reviews.edit', compact('record'));
    }

    public function update(Request $request, LearnerPeerLearningContributionReviews $record)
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

        return redirect()->route('sv.p749.index')->with('success', 'Record updated successfully.');
    }

    public function destroy(LearnerPeerLearningContributionReviews $record)
    {
        abort_unless($record->user_id === Auth::id(), 403);
        $record->delete();

        return redirect()->route('sv.p749.index')->with('success', 'Record deleted successfully.');
    }
}
