<?php

namespace App\Http\Controllers;

use App\Models\CourseAssessmentFollowUpEffectivenessReviews;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CourseAssessmentFollowUpEffectivenessReviewsController extends Controller
{
    public function index()
    {
        $records = CourseAssessmentFollowUpEffectivenessReviews::query()->where('user_id', Auth::id())->latest()->paginate(15);
        return view('modules.course_assessment_follow_up_effectiveness_reviews.index', compact('records'));
    }

    public function create()
    {
        return view('modules.course_assessment_follow_up_effectiveness_reviews.create');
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

        CourseAssessmentFollowUpEffectivenessReviews::create($validated + ['user_id' => Auth::id()]);
        return redirect()->route('sv.p717.index')->with('success', 'Record created successfully.');
    }

    public function show(CourseAssessmentFollowUpEffectivenessReviews $record)
    {
        abort_unless($record->user_id === Auth::id(), 403);
        return view('modules.course_assessment_follow_up_effectiveness_reviews.show', compact('record'));
    }

    public function edit(CourseAssessmentFollowUpEffectivenessReviews $record)
    {
        abort_unless($record->user_id === Auth::id(), 403);
        return view('modules.course_assessment_follow_up_effectiveness_reviews.edit', compact('record'));
    }

    public function update(Request $request, CourseAssessmentFollowUpEffectivenessReviews $record)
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
        return redirect()->route('sv.p717.index')->with('success', 'Record updated successfully.');
    }

    public function destroy(CourseAssessmentFollowUpEffectivenessReviews $record)
    {
        abort_unless($record->user_id === Auth::id(), 403);
        $record->delete();
        return redirect()->route('sv.p717.index')->with('success', 'Record moved to trash.');
    }
}
