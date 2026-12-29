<?php

namespace App\Http\Controllers;

use App\Models\CourseAssessmentFeedbackActionReviews;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CourseAssessmentFeedbackActionReviewsController extends Controller
{
    public function index()
    {
        $records = CourseAssessmentFeedbackActionReviews::query()
            ->where('user_id', Auth::id())
            ->latest()
            ->paginate(15);

        return view('modules.course_assessment_feedback_action_reviews.index', compact('records'));
    }

    public function create()
    {
        return view('modules.course_assessment_feedback_action_reviews.create');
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

        CourseAssessmentFeedbackActionReviews::create($validated + ['user_id' => Auth::id()]);

        return redirect()->route('sv.p697.index')->with('success', 'Record created successfully.');
    }

    public function show(CourseAssessmentFeedbackActionReviews $record)
    {
        abort_unless($record->user_id === Auth::id(), 403);
        return view('modules.course_assessment_feedback_action_reviews.show', compact('record'));
    }

    public function edit(CourseAssessmentFeedbackActionReviews $record)
    {
        abort_unless($record->user_id === Auth::id(), 403);
        return view('modules.course_assessment_feedback_action_reviews.edit', compact('record'));
    }

    public function update(Request $request, CourseAssessmentFeedbackActionReviews $record)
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

        return redirect()->route('sv.p697.index')->with('success', 'Record updated successfully.');
    }

    public function destroy(CourseAssessmentFeedbackActionReviews $record)
    {
        abort_unless($record->user_id === Auth::id(), 403);
        $record->delete();
        return redirect()->route('sv.p697.index')->with('success', 'Record moved to trash.');
    }
}
