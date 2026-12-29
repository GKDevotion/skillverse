<?php

namespace App\Http\Controllers;

use App\Models\LearningResourceApplicationAssessments;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class LearningResourceApplicationAssessmentsController extends Controller
{
    public function index(): View
    {
        $records = LearningResourceApplicationAssessments::query()
            ->where('user_id', auth()->id())
            ->latest()
            ->paginate(15);

        return view('modules.learning_resource_application_assessments.index', compact('records'));
    }

    public function create(): View
    {
        return view('modules.learning_resource_application_assessments.form', ['record' => new LearningResourceApplicationAssessments()]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request);
        $data['user_id'] = $request->user()->id;
        LearningResourceApplicationAssessments::create($data);

        return redirect()->route('sv.p648.index')->with('success', 'Record created successfully.');
    }

    public function edit(LearningResourceApplicationAssessments $record): View
    {
        $this->authorizeOwner($record);
        return view('modules.learning_resource_application_assessments.form', compact('record'));
    }

    public function update(Request $request, LearningResourceApplicationAssessments $record): RedirectResponse
    {
        $this->authorizeOwner($record);
        $record->update($this->validated($request));

        return redirect()->route('sv.p648.index')->with('success', 'Record updated successfully.');
    }

    public function destroy(LearningResourceApplicationAssessments $record): RedirectResponse
    {
        $this->authorizeOwner($record);
        $record->delete();

        return redirect()->route('sv.p648.index')->with('success', 'Record deleted successfully.');
    }

    private function authorizeOwner(LearningResourceApplicationAssessments $record): void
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
