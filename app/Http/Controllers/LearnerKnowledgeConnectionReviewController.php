<?php

namespace App\Http\Controllers;

use App\Models\LearnerKnowledgeConnectionReview;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LearnerKnowledgeConnectionReviewController extends Controller
{
    public function index()
    {
        $records = LearnerKnowledgeConnectionReview::query()
            ->where('user_id', Auth::id())
            ->latest()
            ->paginate(15);

        return view('modules.learner_knowledge_connection_reviews.index', compact('records'));
    }

    public function create()
    {
        return view('modules.learner_knowledge_connection_reviews.form', ['record' => new LearnerKnowledgeConnectionReview()]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:180'],
            'reference_code' => ['nullable', 'string', 'max:80'],
            'status' => ['required', 'in:pending,in_progress,completed,on_hold'],
            'review_date' => ['nullable', 'date'],
            'notes' => ['nullable', 'string', 'max:5000'],
        ]);

        $data['user_id'] = Auth::id();
        LearnerKnowledgeConnectionReview::create($data);

        return redirect()->route('sv.p681.index')
            ->with('success', 'Record created successfully.');
    }

    public function show(LearnerKnowledgeConnectionReview $record)
    {
        abort_unless($record->user_id === Auth::id(), 403);

        return view('modules.learner_knowledge_connection_reviews.show', compact('record'));
    }

    public function edit(LearnerKnowledgeConnectionReview $record)
    {
        abort_unless($record->user_id === Auth::id(), 403);

        return view('modules.learner_knowledge_connection_reviews.form', compact('record'));
    }

    public function update(Request $request, LearnerKnowledgeConnectionReview $record)
    {
        abort_unless($record->user_id === Auth::id(), 403);

        $data = $request->validate([
            'title' => ['required', 'string', 'max:180'],
            'reference_code' => ['nullable', 'string', 'max:80'],
            'status' => ['required', 'in:pending,in_progress,completed,on_hold'],
            'review_date' => ['nullable', 'date'],
            'notes' => ['nullable', 'string', 'max:5000'],
        ]);

        $record->update($data);

        return redirect()->route('sv.p681.index')
            ->with('success', 'Record updated successfully.');
    }

    public function destroy(LearnerKnowledgeConnectionReview $record)
    {
        abort_unless($record->user_id === Auth::id(), 403);
        $record->delete();

        return redirect()->route('sv.p681.index')
            ->with('success', 'Record deleted successfully.');
    }
}
