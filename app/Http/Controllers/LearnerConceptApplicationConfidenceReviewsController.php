<?php

namespace App\Http\Controllers;

use App\Models\LearnerConceptApplicationConfidenceReviews;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LearnerConceptApplicationConfidenceReviewsController extends Controller
{
    public function index()
    {
        $records = LearnerConceptApplicationConfidenceReviews::where('user_id', Auth::id())->latest()->paginate(15);
        return view('modules/learner_concept_application_confidence_reviews.index', compact('records'));
    }

    public function create()
    {
        return view('modules/learner_concept_application_confidence_reviews.create');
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
        LearnerConceptApplicationConfidenceReviews::create($data);

        return redirect()->route('sv.p766.index')->with('success', 'Record created successfully.');
    }

    public function show(LearnerConceptApplicationConfidenceReviews $record)
    {
        abort_unless($record->user_id === Auth::id(), 403);
        return view('modules/learner_concept_application_confidence_reviews.show', compact('record'));
    }

    public function edit(LearnerConceptApplicationConfidenceReviews $record)
    {
        abort_unless($record->user_id === Auth::id(), 403);
        return view('modules/learner_concept_application_confidence_reviews.edit', compact('record'));
    }

    public function update(Request $request, LearnerConceptApplicationConfidenceReviews $record)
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

        return redirect()->route('sv.p766.index')->with('success', 'Record updated successfully.');
    }

    public function destroy(LearnerConceptApplicationConfidenceReviews $record)
    {
        abort_unless($record->user_id === Auth::id(), 403);
        $record->delete();

        return redirect()->route('sv.p766.index')->with('success', 'Record deleted successfully.');
    }
}
