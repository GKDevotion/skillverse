<?php

namespace App\Http\Controllers;

use App\Models\CourseModuleSkillPracticeReadinessReviews;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CourseModuleSkillPracticeReadinessReviewsController extends Controller
{
    public function index()
    {
        $records = CourseModuleSkillPracticeReadinessReviews::where('user_id', Auth::id())->latest()->paginate(15);
        return view('modules/course_module_skill_practice_readiness_reviews.index', compact('records'));
    }

    public function create()
    {
        return view('modules/course_module_skill_practice_readiness_reviews.create');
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
        CourseModuleSkillPracticeReadinessReviews::create($data);

        return redirect()->route('sv.p760.index')->with('success', 'Record created successfully.');
    }

    public function show(CourseModuleSkillPracticeReadinessReviews $record)
    {
        abort_unless($record->user_id === Auth::id(), 403);
        return view('modules/course_module_skill_practice_readiness_reviews.show', compact('record'));
    }

    public function edit(CourseModuleSkillPracticeReadinessReviews $record)
    {
        abort_unless($record->user_id === Auth::id(), 403);
        return view('modules/course_module_skill_practice_readiness_reviews.edit', compact('record'));
    }

    public function update(Request $request, CourseModuleSkillPracticeReadinessReviews $record)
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

        return redirect()->route('sv.p760.index')->with('success', 'Record updated successfully.');
    }

    public function destroy(CourseModuleSkillPracticeReadinessReviews $record)
    {
        abort_unless($record->user_id === Auth::id(), 403);
        $record->delete();

        return redirect()->route('sv.p760.index')->with('success', 'Record deleted successfully.');
    }
}
