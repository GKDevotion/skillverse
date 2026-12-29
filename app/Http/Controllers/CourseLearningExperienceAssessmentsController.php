<?php

namespace App\Http\Controllers;

use App\Models\CourseLearningExperienceAssessments;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CourseLearningExperienceAssessmentsController extends Controller
{
    public function index(Request $request): View
    {
        $records = CourseLearningExperienceAssessments::query()
            ->where('user_id', $request->user()->id)
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('modules.course_learning_experience_assessments.index', compact('records'));
    }

    public function create(): View
    {
        return view('modules.course_learning_experience_assessments.form', ['record' => new CourseLearningExperienceAssessments()]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:180'],
            'reference' => ['nullable', 'string', 'max:100'],
            'status' => ['required', 'in:pending,in_progress,completed,on_hold'],
            'due_date' => ['nullable', 'date'],
            'notes' => ['nullable', 'string', 'max:10000'],
        ]);

        $request->user()->course_learning_experience_assessments()->create($data);

        return redirect()->route('sv.p610.index')->with('success', 'Record created successfully.');
    }

    public function show(Request $request, CourseLearningExperienceAssessments $record): View
    {
        abort_unless($record->user_id === $request->user()->id, 403);
        return view('modules.course_learning_experience_assessments.show', compact('record'));
    }

    public function edit(Request $request, CourseLearningExperienceAssessments $record): View
    {
        abort_unless($record->user_id === $request->user()->id, 403);
        return view('modules.course_learning_experience_assessments.form', compact('record'));
    }

    public function update(Request $request, CourseLearningExperienceAssessments $record): RedirectResponse
    {
        abort_unless($record->user_id === $request->user()->id, 403);
        $data = $request->validate([
            'title' => ['required', 'string', 'max:180'],
            'reference' => ['nullable', 'string', 'max:100'],
            'status' => ['required', 'in:pending,in_progress,completed,on_hold'],
            'due_date' => ['nullable', 'date'],
            'notes' => ['nullable', 'string', 'max:10000'],
        ]);

        $record->update($data);
        return redirect()->route('sv.p610.index')->with('success', 'Record updated successfully.');
    }

    public function destroy(Request $request, CourseLearningExperienceAssessments $record): RedirectResponse
    {
        abort_unless($record->user_id === $request->user()->id, 403);
        $record->delete();
        return redirect()->route('sv.p610.index')->with('success', 'Record deleted successfully.');
    }
}
