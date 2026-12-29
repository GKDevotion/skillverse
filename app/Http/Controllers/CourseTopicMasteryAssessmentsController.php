<?php

namespace App\Http\Controllers;

use App\Models\CourseTopicMasteryAssessments;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CourseTopicMasteryAssessmentsController extends Controller
{
    public function index(): View
    {
        $records = CourseTopicMasteryAssessments::query()
            ->where('user_id', auth()->id())
            ->latest()
            ->paginate(15);

        return view('modules.course_topic_mastery_assessments.index', compact('records'));
    }

    public function create(): View
    {
        return view('modules.course_topic_mastery_assessments.form', ['record' => new CourseTopicMasteryAssessments()]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request);
        $data['user_id'] = $request->user()->id;
        CourseTopicMasteryAssessments::create($data);

        return redirect()->route('sv.p660.index')->with('success', 'Record created successfully.');
    }

    public function edit(CourseTopicMasteryAssessments $record): View
    {
        $this->authorizeOwner($record);
        return view('modules.course_topic_mastery_assessments.form', compact('record'));
    }

    public function update(Request $request, CourseTopicMasteryAssessments $record): RedirectResponse
    {
        $this->authorizeOwner($record);
        $record->update($this->validated($request));

        return redirect()->route('sv.p660.index')->with('success', 'Record updated successfully.');
    }

    public function destroy(CourseTopicMasteryAssessments $record): RedirectResponse
    {
        $this->authorizeOwner($record);
        $record->delete();

        return redirect()->route('sv.p660.index')->with('success', 'Record deleted successfully.');
    }

    private function authorizeOwner(CourseTopicMasteryAssessments $record): void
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
