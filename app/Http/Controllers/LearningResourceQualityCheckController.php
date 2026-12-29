<?php

namespace App\Http\Controllers;

use App\Models\LearningResourceQualityCheck;
use Illuminate\Http\Request;

class LearningResourceQualityCheckController extends Controller
{
    public function index()
    {
        $records = LearningResourceQualityCheck::ownedBy(auth()->id())->latest()->paginate(15);

        return view('modules.learning_resource_quality_checks.index', compact('records'));
    }

    public function create()
    {
        return view('modules.learning_resource_quality_checks.create');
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

        LearningResourceQualityCheck::create($data + ['user_id' => $request->user()->id]);

        return redirect()->route('sv.p528.index')
            ->with('success', 'Record created successfully.');
    }

    public function edit(LearningResourceQualityCheck $record)
    {
        abort_unless($record->user_id === auth()->id(), 403);

        return view('modules.learning_resource_quality_checks.edit', compact('record'));
    }

    public function update(Request $request, LearningResourceQualityCheck $record)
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

        return redirect()->route('sv.p528.index')
            ->with('success', 'Record updated successfully.');
    }

    public function destroy(LearningResourceQualityCheck $record)
    {
        abort_unless($record->user_id === auth()->id(), 403);

        $record->delete();

        return redirect()->route('sv.p528.index')
            ->with('success', 'Record deleted successfully.');
    }
}
