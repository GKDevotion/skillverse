<?php

namespace App\Http\Controllers;

use App\Models\LearningResourceGuidedApplicationReviews;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LearningResourceGuidedApplicationReviewsController extends Controller
{
    public function index()
    {
        $records = LearningResourceGuidedApplicationReviews::query()->where('user_id', Auth::id())->latest()->paginate(15);
        return view('modules.learning_resource_guided_application_reviews.index', compact('records'));
    }

    public function create()
    {
        return view('modules.learning_resource_guided_application_reviews.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:180'],
            'reference_code' => ['nullable', 'string', 'max:80'],
            'status' => ['required', 'in:draft,in_progress,completed,on_hold'],
            'review_date' => ['nullable', 'date'],
            'notes' => ['nullable', 'string', 'max:10000'],
        ]);

        LearningResourceGuidedApplicationReviews::create($validated + ['user_id' => Auth::id()]);
        return redirect()->route('sv.p728.index')->with('success', 'Record created successfully.');
    }

    public function show(LearningResourceGuidedApplicationReviews $record)
    {
        abort_unless($record->user_id === Auth::id(), 403);
        return view('modules.learning_resource_guided_application_reviews.show', compact('record'));
    }

    public function edit(LearningResourceGuidedApplicationReviews $record)
    {
        abort_unless($record->user_id === Auth::id(), 403);
        return view('modules.learning_resource_guided_application_reviews.edit', compact('record'));
    }

    public function update(Request $request, LearningResourceGuidedApplicationReviews $record)
    {
        abort_unless($record->user_id === Auth::id(), 403);
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:180'],
            'reference_code' => ['nullable', 'string', 'max:80'],
            'status' => ['required', 'in:draft,in_progress,completed,on_hold'],
            'review_date' => ['nullable', 'date'],
            'notes' => ['nullable', 'string', 'max:10000'],
        ]);

        $record->update($validated);
        return redirect()->route('sv.p728.index')->with('success', 'Record updated successfully.');
    }

    public function destroy(LearningResourceGuidedApplicationReviews $record)
    {
        abort_unless($record->user_id === Auth::id(), 403);
        $record->delete();
        return redirect()->route('sv.p728.index')->with('success', 'Record moved to trash.');
    }
}
