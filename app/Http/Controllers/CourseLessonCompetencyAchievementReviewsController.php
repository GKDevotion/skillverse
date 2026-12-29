<?php

namespace App\Http\Controllers;

use App\Models\CourseLessonCompetencyAchievementReviews;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CourseLessonCompetencyAchievementReviewsController extends Controller
{
    public function index()
    {
        $records = CourseLessonCompetencyAchievementReviews::query()->where('user_id', Auth::id())->latest()->paginate(15);
        return view('modules.course_lesson_competency_achievement_reviews.index', compact('records'));
    }

    public function create()
    {
        return view('modules.course_lesson_competency_achievement_reviews.create');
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

        CourseLessonCompetencyAchievementReviews::create($validated + ['user_id' => Auth::id()]);
        return redirect()->route('sv.p713.index')->with('success', 'Record created successfully.');
    }

    public function show(CourseLessonCompetencyAchievementReviews $record)
    {
        abort_unless($record->user_id === Auth::id(), 403);
        return view('modules.course_lesson_competency_achievement_reviews.show', compact('record'));
    }

    public function edit(CourseLessonCompetencyAchievementReviews $record)
    {
        abort_unless($record->user_id === Auth::id(), 403);
        return view('modules.course_lesson_competency_achievement_reviews.edit', compact('record'));
    }

    public function update(Request $request, CourseLessonCompetencyAchievementReviews $record)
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
        return redirect()->route('sv.p713.index')->with('success', 'Record updated successfully.');
    }

    public function destroy(CourseLessonCompetencyAchievementReviews $record)
    {
        abort_unless($record->user_id === Auth::id(), 403);
        $record->delete();
        return redirect()->route('sv.p713.index')->with('success', 'Record moved to trash.');
    }
}
