<?php

namespace App\Http\Controllers;

use App\Models\LearningSessionFacilitationExperienceReview;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LearningSessionFacilitationExperienceReviewController extends Controller
{
    public function index()
    {
        $records = LearningSessionFacilitationExperienceReview::query()
            ->where('user_id', Auth::id())
            ->latest()
            ->paginate(15);

        return view('modules.learning_session_facilitation_experience_reviews.index', compact('records'));
    }

    public function create()
    {
        return view('modules.learning_session_facilitation_experience_reviews.form', ['record' => new LearningSessionFacilitationExperienceReview()]);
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
        LearningSessionFacilitationExperienceReview::create($data);

        return redirect()->route('sv.p695.index')
            ->with('success', 'Record created successfully.');
    }

    public function show(LearningSessionFacilitationExperienceReview $record)
    {
        abort_unless($record->user_id === Auth::id(), 403);

        return view('modules.learning_session_facilitation_experience_reviews.show', compact('record'));
    }

    public function edit(LearningSessionFacilitationExperienceReview $record)
    {
        abort_unless($record->user_id === Auth::id(), 403);

        return view('modules.learning_session_facilitation_experience_reviews.form', compact('record'));
    }

    public function update(Request $request, LearningSessionFacilitationExperienceReview $record)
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

        return redirect()->route('sv.p695.index')
            ->with('success', 'Record updated successfully.');
    }

    public function destroy(LearningSessionFacilitationExperienceReview $record)
    {
        abort_unless($record->user_id === Auth::id(), 403);
        $record->delete();

        return redirect()->route('sv.p695.index')
            ->with('success', 'Record deleted successfully.');
    }
}
