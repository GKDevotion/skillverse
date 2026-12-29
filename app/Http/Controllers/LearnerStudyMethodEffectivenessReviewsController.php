<?php

namespace App\Http\Controllers;

use App\Models\LearnerStudyMethodEffectivenessReviews;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LearnerStudyMethodEffectivenessReviewsController extends Controller
{
    public function index()
    {
        $records = LearnerStudyMethodEffectivenessReviews::where('user_id', Auth::id())->latest()->paginate(15);
        return view('modules/learner_study_method_effectiveness_reviews.index', compact('records'));
    }

    public function create()
    {
        return view('modules/learner_study_method_effectiveness_reviews.create');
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
        LearnerStudyMethodEffectivenessReviews::create($data);

        return redirect()->route('sv.p754.index')->with('success', 'Record created successfully.');
    }

    public function show(LearnerStudyMethodEffectivenessReviews $record)
    {
        abort_unless($record->user_id === Auth::id(), 403);
        return view('modules/learner_study_method_effectiveness_reviews.show', compact('record'));
    }

    public function edit(LearnerStudyMethodEffectivenessReviews $record)
    {
        abort_unless($record->user_id === Auth::id(), 403);
        return view('modules/learner_study_method_effectiveness_reviews.edit', compact('record'));
    }

    public function update(Request $request, LearnerStudyMethodEffectivenessReviews $record)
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

        return redirect()->route('sv.p754.index')->with('success', 'Record updated successfully.');
    }

    public function destroy(LearnerStudyMethodEffectivenessReviews $record)
    {
        abort_unless($record->user_id === Auth::id(), 403);
        $record->delete();

        return redirect()->route('sv.p754.index')->with('success', 'Record deleted successfully.');
    }
}
