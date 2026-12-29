<?php

namespace App\Http\Controllers;

use App\Models\CourseCompletionReadinessAssessment;
use Illuminate\Http\Request;

class CourseCompletionReadinessAssessmentController extends Controller
{
    public function index()
    {
        $records = CourseCompletionReadinessAssessment::ownedBy(auth()->id())->latest()->paginate(15);
        return view('skillverse.course_completion_readiness_assessments.index', compact('records'));
    }

    public function create()
    {
        return view('skillverse.course_completion_readiness_assessments.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:180'],
            'reference_code' => ['nullable', 'string', 'max:80'],
            'status' => ['required', 'in:pending,in_progress,completed,on_hold'],
            'due_date' => ['nullable', 'date'],
            'notes' => ['nullable', 'string', 'max:5000'],
        ]);
        CourseCompletionReadinessAssessment::create($data + ['user_id' => $request->user()->id]);
        return redirect()->route('sv.p485.index')->with('success', 'Record created successfully.');
    }

    public function edit(CourseCompletionReadinessAssessment $record)
    {
        abort_unless($record->user_id === auth()->id(), 403);
        return view('skillverse.course_completion_readiness_assessments.edit', compact('record'));
    }

    public function update(Request $request, CourseCompletionReadinessAssessment $record)
    {
        abort_unless($record->user_id === auth()->id(), 403);
        $data = $request->validate([
            'title' => ['required', 'string', 'max:180'],
            'reference_code' => ['nullable', 'string', 'max:80'],
            'status' => ['required', 'in:pending,in_progress,completed,on_hold'],
            'due_date' => ['nullable', 'date'],
            'notes' => ['nullable', 'string', 'max:5000'],
        ]);
        $record->update($data);
        return redirect()->route('sv.p485.index')->with('success', 'Record updated successfully.');
    }

    public function destroy(CourseCompletionReadinessAssessment $record)
    {
        abort_unless($record->user_id === auth()->id(), 403);
        $record->delete();
        return redirect()->route('sv.p485.index')->with('success', 'Record deleted successfully.');
    }
}
