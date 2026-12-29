<?php

namespace App\Http\Controllers;

use App\Models\LearningResourceAccessibilityChecks;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LearningResourceAccessibilityChecksController extends Controller
{
    public function index()
    {
        $records = LearningResourceAccessibilityChecks::query()
            ->where('user_id', Auth::id())
            ->latest()
            ->paginate(15);

        return view('modules.learning_resource_accessibility_checks.index', compact('records'));
    }

    public function create()
    {
        return view('modules.learning_resource_accessibility_checks.create');
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);
        $data['user_id'] = Auth::id();
        LearningResourceAccessibilityChecks::create($data);

        return redirect()->route('sv.p538.index')->with('success', 'Record created successfully.');
    }

    public function show(LearningResourceAccessibilityChecks $record)
    {
        $this->authorizeOwner($record);
        return view('modules.learning_resource_accessibility_checks.show', compact('record'));
    }

    public function edit(LearningResourceAccessibilityChecks $record)
    {
        $this->authorizeOwner($record);
        return view('modules.learning_resource_accessibility_checks.edit', compact('record'));
    }

    public function update(Request $request, LearningResourceAccessibilityChecks $record)
    {
        $this->authorizeOwner($record);
        $record->update($this->validated($request));

        return redirect()->route('sv.p538.index')->with('success', 'Record updated successfully.');
    }

    public function destroy(LearningResourceAccessibilityChecks $record)
    {
        $this->authorizeOwner($record);
        $record->delete();

        return redirect()->route('sv.p538.index')->with('success', 'Record deleted successfully.');
    }

    private function authorizeOwner(LearningResourceAccessibilityChecks $record): void
    {
        abort_unless($record->user_id === Auth::id(), 403);
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'title' => ['required', 'string', 'max:180'],
            'reference' => ['nullable', 'string', 'max:100'],
            'status' => ['required', 'in:draft,in_progress,completed,on_hold'],
            'due_date' => ['nullable', 'date'],
            'notes' => ['nullable', 'string', 'max:5000'],
        ]);
    }
}
