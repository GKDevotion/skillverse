<?php

namespace App\Http\Controllers;

use App\Models\LearningResourceStudySupportReviews;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LearningResourceStudySupportReviewsController extends Controller
{
    public function index()
    {
        $records = LearningResourceStudySupportReviews::where('user_id', Auth::id())->latest()->paginate(15);
        return view('modules/learning_resource_study_support_reviews.index', compact('records'));
    }

    public function create()
    {
        return view('modules/learning_resource_study_support_reviews.create');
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
        LearningResourceStudySupportReviews::create($data);

        return redirect()->route('sv.p768.index')->with('success', 'Record created successfully.');
    }

    public function show(LearningResourceStudySupportReviews $record)
    {
        abort_unless($record->user_id === Auth::id(), 403);
        return view('modules/learning_resource_study_support_reviews.show', compact('record'));
    }

    public function edit(LearningResourceStudySupportReviews $record)
    {
        abort_unless($record->user_id === Auth::id(), 403);
        return view('modules/learning_resource_study_support_reviews.edit', compact('record'));
    }

    public function update(Request $request, LearningResourceStudySupportReviews $record)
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

        return redirect()->route('sv.p768.index')->with('success', 'Record updated successfully.');
    }

    public function destroy(LearningResourceStudySupportReviews $record)
    {
        abort_unless($record->user_id === Auth::id(), 403);
        $record->delete();

        return redirect()->route('sv.p768.index')->with('success', 'Record deleted successfully.');
    }
}
