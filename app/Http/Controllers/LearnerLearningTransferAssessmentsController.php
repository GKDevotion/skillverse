<?php

namespace App\Http\Controllers;

use App\Models\LearnerLearningTransferAssessments;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class LearnerLearningTransferAssessmentsController extends Controller
{
    public function index(Request $request): View
    {
        $records = LearnerLearningTransferAssessments::query()
            ->where('user_id', $request->user()->id)
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('modules.learner_learning_transfer_assessments.index', compact('records'));
    }

    public function create(): View
    {
        return view('modules.learner_learning_transfer_assessments.form', ['record' => new LearnerLearningTransferAssessments()]);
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

        $request->user()->learner_learning_transfer_assessments()->create($data);

        return redirect()->route('sv.p606.index')->with('success', 'Record created successfully.');
    }

    public function show(Request $request, LearnerLearningTransferAssessments $record): View
    {
        abort_unless($record->user_id === $request->user()->id, 403);
        return view('modules.learner_learning_transfer_assessments.show', compact('record'));
    }

    public function edit(Request $request, LearnerLearningTransferAssessments $record): View
    {
        abort_unless($record->user_id === $request->user()->id, 403);
        return view('modules.learner_learning_transfer_assessments.form', compact('record'));
    }

    public function update(Request $request, LearnerLearningTransferAssessments $record): RedirectResponse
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
        return redirect()->route('sv.p606.index')->with('success', 'Record updated successfully.');
    }

    public function destroy(Request $request, LearnerLearningTransferAssessments $record): RedirectResponse
    {
        abort_unless($record->user_id === $request->user()->id, 403);
        $record->delete();
        return redirect()->route('sv.p606.index')->with('success', 'Record deleted successfully.');
    }
}
