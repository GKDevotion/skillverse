<?php

namespace App\Http\Controllers;

use App\Models\LearnerStudyProgressAssessments;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class LearnerStudyProgressAssessmentsController extends Controller
{
    public function index(Request $request): View
    {
        $records = LearnerStudyProgressAssessments::query()
            ->where('user_id', $request->user()->id)
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('modules.learner_study_progress_assessments.index', compact('records'));
    }

    public function create(): View
    {
        return view('modules.learner_study_progress_assessments.form', ['record' => new LearnerStudyProgressAssessments()]);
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

        $request->user()->learner_study_progress_assessments()->create($data);

        return redirect()->route('sv.p614.index')->with('success', 'Record created successfully.');
    }

    public function show(Request $request, LearnerStudyProgressAssessments $record): View
    {
        abort_unless($record->user_id === $request->user()->id, 403);
        return view('modules.learner_study_progress_assessments.show', compact('record'));
    }

    public function edit(Request $request, LearnerStudyProgressAssessments $record): View
    {
        abort_unless($record->user_id === $request->user()->id, 403);
        return view('modules.learner_study_progress_assessments.form', compact('record'));
    }

    public function update(Request $request, LearnerStudyProgressAssessments $record): RedirectResponse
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
        return redirect()->route('sv.p614.index')->with('success', 'Record updated successfully.');
    }

    public function destroy(Request $request, LearnerStudyProgressAssessments $record): RedirectResponse
    {
        abort_unless($record->user_id === $request->user()->id, 403);
        $record->delete();
        return redirect()->route('sv.p614.index')->with('success', 'Record deleted successfully.');
    }
}
