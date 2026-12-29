<?php

namespace App\Http\Controllers;

use App\Models\CourseLessonOutcomeAchievementAssessments;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CourseLessonOutcomeAchievementAssessmentsController extends Controller
{
    public function index()
    {
        $records = CourseLessonOutcomeAchievementAssessments::query()
            ->where('user_id', Auth::id())
            ->latest()
            ->paginate(15);

        return view('modules.course_lesson_outcome_achievement_assessments.index', compact('records'));
    }

    public function create()
    {
        return view('modules.course_lesson_outcome_achievement_assessments.create');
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

        CourseLessonOutcomeAchievementAssessments::create($validated + ['user_id' => Auth::id()]);

        return redirect()->route('sv.p703.index')->with('success', 'Record created successfully.');
    }

    public function show(CourseLessonOutcomeAchievementAssessments $record)
    {
        abort_unless($record->user_id === Auth::id(), 403);
        return view('modules.course_lesson_outcome_achievement_assessments.show', compact('record'));
    }

    public function edit(CourseLessonOutcomeAchievementAssessments $record)
    {
        abort_unless($record->user_id === Auth::id(), 403);
        return view('modules.course_lesson_outcome_achievement_assessments.edit', compact('record'));
    }

    public function update(Request $request, CourseLessonOutcomeAchievementAssessments $record)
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

        return redirect()->route('sv.p703.index')->with('success', 'Record updated successfully.');
    }

    public function destroy(CourseLessonOutcomeAchievementAssessments $record)
    {
        abort_unless($record->user_id === Auth::id(), 403);
        $record->delete();
        return redirect()->route('sv.p703.index')->with('success', 'Record moved to trash.');
    }
}
