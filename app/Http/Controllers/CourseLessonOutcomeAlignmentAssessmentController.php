<?php

namespace App\Http\Controllers;

use App\Models\CourseLessonOutcomeAlignmentAssessment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CourseLessonOutcomeAlignmentAssessmentController extends Controller
{
    public function index()
    {
        $records = CourseLessonOutcomeAlignmentAssessment::query()
            ->where('user_id', Auth::id())
            ->latest()
            ->paginate(15);

        return view('modules.course_lesson_outcome_alignment_assessments.index', compact('records'));
    }

    public function create()
    {
        return view('modules.course_lesson_outcome_alignment_assessments.form', ['record' => new CourseLessonOutcomeAlignmentAssessment()]);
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
        CourseLessonOutcomeAlignmentAssessment::create($data);

        return redirect()->route('sv.p683.index')
            ->with('success', 'Record created successfully.');
    }

    public function show(CourseLessonOutcomeAlignmentAssessment $record)
    {
        abort_unless($record->user_id === Auth::id(), 403);

        return view('modules.course_lesson_outcome_alignment_assessments.show', compact('record'));
    }

    public function edit(CourseLessonOutcomeAlignmentAssessment $record)
    {
        abort_unless($record->user_id === Auth::id(), 403);

        return view('modules.course_lesson_outcome_alignment_assessments.form', compact('record'));
    }

    public function update(Request $request, CourseLessonOutcomeAlignmentAssessment $record)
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

        return redirect()->route('sv.p683.index')
            ->with('success', 'Record updated successfully.');
    }

    public function destroy(CourseLessonOutcomeAlignmentAssessment $record)
    {
        abort_unless($record->user_id === Auth::id(), 403);
        $record->delete();

        return redirect()->route('sv.p683.index')
            ->with('success', 'Record deleted successfully.');
    }
}
