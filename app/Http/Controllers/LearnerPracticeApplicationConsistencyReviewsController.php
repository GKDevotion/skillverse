<?php

namespace App\Http\Controllers;

use App\Models\LearnerPracticeApplicationConsistencyReviews;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LearnerPracticeApplicationConsistencyReviewsController extends Controller
{
    public function index()
    {
        $records = LearnerPracticeApplicationConsistencyReviews::where('user_id', Auth::id())->latest()->paginate(15);
        return view('modules/learner_practice_application_consistency_reviews.index', compact('records'));
    }

    public function create()
    {
        return view('modules/learner_practice_application_consistency_reviews.create');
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
        LearnerPracticeApplicationConsistencyReviews::create($data);

        return redirect()->route('sv.p774.index')->with('success', 'Record created successfully.');
    }

    public function show(LearnerPracticeApplicationConsistencyReviews $record)
    {
        abort_unless($record->user_id === Auth::id(), 403);
        return view('modules/learner_practice_application_consistency_reviews.show', compact('record'));
    }

    public function edit(LearnerPracticeApplicationConsistencyReviews $record)
    {
        abort_unless($record->user_id === Auth::id(), 403);
        return view('modules/learner_practice_application_consistency_reviews.edit', compact('record'));
    }

    public function update(Request $request, LearnerPracticeApplicationConsistencyReviews $record)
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

        return redirect()->route('sv.p774.index')->with('success', 'Record updated successfully.');
    }

    public function destroy(LearnerPracticeApplicationConsistencyReviews $record)
    {
        abort_unless($record->user_id === Auth::id(), 403);
        $record->delete();

        return redirect()->route('sv.p774.index')->with('success', 'Record deleted successfully.');
    }
}
