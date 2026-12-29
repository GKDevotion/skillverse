<?php

namespace App\Http\Controllers;

use App\Models\LearnerEngagementImprovementAction;
use Illuminate\Http\Request;

class LearnerEngagementImprovementActionController extends Controller
{
    public function index()
    {
        $records = LearnerEngagementImprovementAction::ownedBy(auth()->id())->latest()->paginate(15);

        return view('modules.learner_engagement_improvement_actions.index', compact('records'));
    }

    public function create()
    {
        return view('modules.learner_engagement_improvement_actions.create');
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

        LearnerEngagementImprovementAction::create($data + ['user_id' => $request->user()->id]);

        return redirect()
            ->route('sv.p519.index')
            ->with('success', 'Record created successfully.');
    }

    public function edit(LearnerEngagementImprovementAction $record)
    {
        abort_unless($record->user_id === auth()->id(), 403);

        return view('modules.learner_engagement_improvement_actions.edit', compact('record'));
    }

    public function update(Request $request, LearnerEngagementImprovementAction $record)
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

        return redirect()
            ->route('sv.p519.index')
            ->with('success', 'Record updated successfully.');
    }

    public function destroy(LearnerEngagementImprovementAction $record)
    {
        abort_unless($record->user_id === auth()->id(), 403);

        $record->delete();

        return redirect()
            ->route('sv.p519.index')
            ->with('success', 'Record deleted successfully.');
    }
}
