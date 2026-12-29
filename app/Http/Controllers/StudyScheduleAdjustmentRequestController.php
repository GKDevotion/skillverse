<?php

namespace App\Http\Controllers;

use App\Models\StudyScheduleAdjustmentRequest;
use Illuminate\Http\Request;

class StudyScheduleAdjustmentRequestController extends Controller
{
    public function index()
    {
        $records = StudyScheduleAdjustmentRequest::ownedBy(auth()->id())->latest()->paginate(15);
        return view('skillverse.study_schedule_adjustment_requests.index', compact('records'));
    }

    public function create()
    {
        return view('skillverse.study_schedule_adjustment_requests.create');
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

        StudyScheduleAdjustmentRequest::create($data + ['user_id' => $request->user()->id]);

        return redirect()->route('sv.p487.index')->with('success', 'Record created successfully.');
    }

    public function edit(StudyScheduleAdjustmentRequest $record)
    {
        abort_unless($record->user_id === auth()->id(), 403);
        return view('skillverse.study_schedule_adjustment_requests.edit', compact('record'));
    }

    public function update(Request $request, StudyScheduleAdjustmentRequest $record)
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

        return redirect()->route('sv.p487.index')->with('success', 'Record updated successfully.');
    }

    public function destroy(StudyScheduleAdjustmentRequest $record)
    {
        abort_unless($record->user_id === auth()->id(), 403);
        $record->delete();

        return redirect()->route('sv.p487.index')->with('success', 'Record deleted successfully.');
    }
}
