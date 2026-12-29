<?php

namespace App\Http\Controllers;

use App\Models\LearningActivityEngagementQualityReviews;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LearningActivityEngagementQualityReviewsController extends Controller
{
    public function index()
    {
        $records = LearningActivityEngagementQualityReviews::query()->where('user_id', Auth::id())->latest()->paginate(15);
        return view('modules.learning_activity_engagement_quality_reviews.index', compact('records'));
    }

    public function create()
    {
        return view('modules.learning_activity_engagement_quality_reviews.create');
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

        LearningActivityEngagementQualityReviews::create($validated + ['user_id' => Auth::id()]);
        return redirect()->route('sv.p712.index')->with('success', 'Record created successfully.');
    }

    public function show(LearningActivityEngagementQualityReviews $record)
    {
        abort_unless($record->user_id === Auth::id(), 403);
        return view('modules.learning_activity_engagement_quality_reviews.show', compact('record'));
    }

    public function edit(LearningActivityEngagementQualityReviews $record)
    {
        abort_unless($record->user_id === Auth::id(), 403);
        return view('modules.learning_activity_engagement_quality_reviews.edit', compact('record'));
    }

    public function update(Request $request, LearningActivityEngagementQualityReviews $record)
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
        return redirect()->route('sv.p712.index')->with('success', 'Record updated successfully.');
    }

    public function destroy(LearningActivityEngagementQualityReviews $record)
    {
        abort_unless($record->user_id === Auth::id(), 403);
        $record->delete();
        return redirect()->route('sv.p712.index')->with('success', 'Record moved to trash.');
    }
}
