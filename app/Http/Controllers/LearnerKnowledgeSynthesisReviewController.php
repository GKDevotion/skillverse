<?php

namespace App\Http\Controllers;

use App\Models\LearnerKnowledgeSynthesisReview;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LearnerKnowledgeSynthesisReviewController extends Controller
{
    public function index()
    {
        $records = LearnerKnowledgeSynthesisReview::where('user_id', Auth::id())
            ->latest()->paginate(15);

        return view('modules.learner_knowledge_synthesis_reviews.index', compact('records'));
    }

    public function create()
    {
        return view('modules.learner_knowledge_synthesis_reviews.form', ['record' => new LearnerKnowledgeSynthesisReview()]);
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
        LearnerKnowledgeSynthesisReview::create($data);

        return redirect()->route('sv.p671.index')->with('success', 'Record created successfully.');
    }

    public function show(LearnerKnowledgeSynthesisReview $record)
    {
        abort_unless($record->user_id === Auth::id(), 403);
        return view('modules.learner_knowledge_synthesis_reviews.show', compact('record'));
    }

    public function edit(LearnerKnowledgeSynthesisReview $record)
    {
        abort_unless($record->user_id === Auth::id(), 403);
        return view('modules.learner_knowledge_synthesis_reviews.form', compact('record'));
    }

    public function update(Request $request, LearnerKnowledgeSynthesisReview $record)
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

        return redirect()->route('sv.p671.index')->with('success', 'Record updated successfully.');
    }

    public function destroy(LearnerKnowledgeSynthesisReview $record)
    {
        abort_unless($record->user_id === Auth::id(), 403);
        $record->delete();

        return redirect()->route('sv.p671.index')->with('success', 'Record deleted successfully.');
    }
}
