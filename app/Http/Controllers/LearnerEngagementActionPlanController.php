<?php

namespace App\Http\Controllers;

use App\Models\LearnerEngagementActionPlan;
use Illuminate\Http\Request;

class LearnerEngagementActionPlanController extends Controller
{
    public function index()
    {
        $records = LearnerEngagementActionPlan::ownedBy(auth()->id())->latest()->paginate(15);
        return view('skillverse.learner_engagement_action_plans.index', compact('records'));
    }

    public function create()
    {
        return view('skillverse.learner_engagement_action_plans.create');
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

        LearnerEngagementActionPlan::create($data + ['user_id' => $request->user()->id]);

        return redirect()->route('sv.p486.index')->with('success', 'Record created successfully.');
    }

    public function edit(LearnerEngagementActionPlan $record)
    {
        abort_unless($record->user_id === auth()->id(), 403);
        return view('skillverse.learner_engagement_action_plans.edit', compact('record'));
    }

    public function update(Request $request, LearnerEngagementActionPlan $record)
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

        return redirect()->route('sv.p486.index')->with('success', 'Record updated successfully.');
    }

    public function destroy(LearnerEngagementActionPlan $record)
    {
        abort_unless($record->user_id === auth()->id(), 403);
        $record->delete();

        return redirect()->route('sv.p486.index')->with('success', 'Record deleted successfully.');
    }
}
