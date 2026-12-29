<?php

namespace App\Http\Controllers;

use App\Models\CourseLessonSequencingAssessments;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CourseLessonSequencingAssessmentsController extends Controller
{
    public function index(): View
    {
        $records = CourseLessonSequencingAssessments::query()
            ->where('user_id', auth()->id())
            ->latest()
            ->paginate(15);

        return view('modules.course_lesson_sequencing_assessments.index', compact('records'));
    }

    public function create(): View
    {
        return view('modules.course_lesson_sequencing_assessments.form', ['record' => new CourseLessonSequencingAssessments()]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request);
        $data['user_id'] = $request->user()->id;
        CourseLessonSequencingAssessments::create($data);

        return redirect()->route('sv.p663.index')->with('success', 'Record created successfully.');
    }

    public function edit(CourseLessonSequencingAssessments $record): View
    {
        $this->authorizeOwner($record);
        return view('modules.course_lesson_sequencing_assessments.form', compact('record'));
    }

    public function update(Request $request, CourseLessonSequencingAssessments $record): RedirectResponse
    {
        $this->authorizeOwner($record);
        $record->update($this->validated($request));

        return redirect()->route('sv.p663.index')->with('success', 'Record updated successfully.');
    }

    public function destroy(CourseLessonSequencingAssessments $record): RedirectResponse
    {
        $this->authorizeOwner($record);
        $record->delete();

        return redirect()->route('sv.p663.index')->with('success', 'Record deleted successfully.');
    }

    private function authorizeOwner(CourseLessonSequencingAssessments $record): void
    {
        abort_unless((int) $record->user_id === (int) auth()->id(), 403);
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'title' => ['required', 'string', 'max:180'],
            'reference_code' => ['nullable', 'string', 'max:80'],
            'status' => ['required', 'in:pending,in_review,completed,on_hold'],
            'reviewed_on' => ['nullable', 'date'],
            'due_on' => ['nullable', 'date'],
            'notes' => ['nullable', 'string', 'max:5000'],
        ]);
    }
}
