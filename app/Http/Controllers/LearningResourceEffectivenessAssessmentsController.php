<?php

namespace App\Http\Controllers;

use App\Models\LearningResourceEffectivenessAssessments;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class LearningResourceEffectivenessAssessmentsController extends Controller
{
    public function index(Request $request): View
    {
        $records = LearningResourceEffectivenessAssessments::query()
            ->where('user_id', $request->user()->id)
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('modules.learning_resource_effectiveness_assessments.index', compact('records'));
    }

    public function create(): View
    {
        return view('modules.learning_resource_effectiveness_assessments.form', ['record' => new LearningResourceEffectivenessAssessments()]);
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

        $request->user()->learning_resource_effectiveness_assessments()->create($data);

        return redirect()->route('sv.p608.index')->with('success', 'Record created successfully.');
    }

    public function show(Request $request, LearningResourceEffectivenessAssessments $record): View
    {
        abort_unless($record->user_id === $request->user()->id, 403);
        return view('modules.learning_resource_effectiveness_assessments.show', compact('record'));
    }

    public function edit(Request $request, LearningResourceEffectivenessAssessments $record): View
    {
        abort_unless($record->user_id === $request->user()->id, 403);
        return view('modules.learning_resource_effectiveness_assessments.form', compact('record'));
    }

    public function update(Request $request, LearningResourceEffectivenessAssessments $record): RedirectResponse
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
        return redirect()->route('sv.p608.index')->with('success', 'Record updated successfully.');
    }

    public function destroy(Request $request, LearningResourceEffectivenessAssessments $record): RedirectResponse
    {
        abort_unless($record->user_id === $request->user()->id, 403);
        $record->delete();
        return redirect()->route('sv.p608.index')->with('success', 'Record deleted successfully.');
    }
}
