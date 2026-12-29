<?php

namespace App\Http\Controllers;

use App\Models\LearningActivityEngagementAccessibilityReview;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LearningActivityEngagementAccessibilityReviewController extends Controller
{
    public function index()
    {
        $records = LearningActivityEngagementAccessibilityReview::where('user_id', Auth::id())
            ->latest()->paginate(15);

        return view('modules.learning_activity_engagement_accessibility_reviews.index', compact('records'));
    }

    public function create()
    {
        return view('modules.learning_activity_engagement_accessibility_reviews.form', ['record' => new LearningActivityEngagementAccessibilityReview()]);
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
        LearningActivityEngagementAccessibilityReview::create($data);

        return redirect()->route('sv.p672.index')->with('success', 'Record created successfully.');
    }

    public function show(LearningActivityEngagementAccessibilityReview $record)
    {
        abort_unless($record->user_id === Auth::id(), 403);
        return view('modules.learning_activity_engagement_accessibility_reviews.show', compact('record'));
    }

    public function edit(LearningActivityEngagementAccessibilityReview $record)
    {
        abort_unless($record->user_id === Auth::id(), 403);
        return view('modules.learning_activity_engagement_accessibility_reviews.form', compact('record'));
    }

    public function update(Request $request, LearningActivityEngagementAccessibilityReview $record)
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

        return redirect()->route('sv.p672.index')->with('success', 'Record updated successfully.');
    }

    public function destroy(LearningActivityEngagementAccessibilityReview $record)
    {
        abort_unless($record->user_id === Auth::id(), 403);
        $record->delete();

        return redirect()->route('sv.p672.index')->with('success', 'Record deleted successfully.');
    }
}
