<?php

namespace App\Http\Controllers;

use App\Models\LearnerConceptUnderstandingConfidenceReviews;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LearnerConceptUnderstandingConfidenceReviewsController extends Controller
{
    public function index()
    {
        $records = LearnerConceptUnderstandingConfidenceReviews::where('user_id', Auth::id())->latest()->paginate(15);
        return view('modules/learner_concept_understanding_confidence_reviews.index', compact('records'));
    }

    public function create()
    {
        return view('modules/learner_concept_understanding_confidence_reviews.create');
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
        LearnerConceptUnderstandingConfidenceReviews::create($data);

        return redirect()->route('sv.p756.index')->with('success', 'Record created successfully.');
    }

    public function show(LearnerConceptUnderstandingConfidenceReviews $record)
    {
        abort_unless($record->user_id === Auth::id(), 403);
        return view('modules/learner_concept_understanding_confidence_reviews.show', compact('record'));
    }

    public function edit(LearnerConceptUnderstandingConfidenceReviews $record)
    {
        abort_unless($record->user_id === Auth::id(), 403);
        return view('modules/learner_concept_understanding_confidence_reviews.edit', compact('record'));
    }

    public function update(Request $request, LearnerConceptUnderstandingConfidenceReviews $record)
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

        return redirect()->route('sv.p756.index')->with('success', 'Record updated successfully.');
    }

    public function destroy(LearnerConceptUnderstandingConfidenceReviews $record)
    {
        abort_unless($record->user_id === Auth::id(), 403);
        $record->delete();

        return redirect()->route('sv.p756.index')->with('success', 'Record deleted successfully.');
    }
}
