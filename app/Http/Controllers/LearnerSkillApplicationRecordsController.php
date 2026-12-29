<?php

namespace App\Http\Controllers;

use App\Models\LearnerSkillApplicationRecords;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LearnerSkillApplicationRecordsController extends Controller
{
    public function index()
    {
        $records = LearnerSkillApplicationRecords::query()
            ->where('user_id', Auth::id())
            ->latest()
            ->paginate(15);

        return view('modules.learner_skill_application_records.index', compact('records'));
    }

    public function create()
    {
        return view('modules.learner_skill_application_records.create');
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);
        $data['user_id'] = Auth::id();
        LearnerSkillApplicationRecords::create($data);

        return redirect()->route('sv.p542.index')->with('success', 'Record created successfully.');
    }

    public function show(LearnerSkillApplicationRecords $record)
    {
        $this->authorizeOwner($record);
        return view('modules.learner_skill_application_records.show', compact('record'));
    }

    public function edit(LearnerSkillApplicationRecords $record)
    {
        $this->authorizeOwner($record);
        return view('modules.learner_skill_application_records.edit', compact('record'));
    }

    public function update(Request $request, LearnerSkillApplicationRecords $record)
    {
        $this->authorizeOwner($record);
        $record->update($this->validated($request));

        return redirect()->route('sv.p542.index')->with('success', 'Record updated successfully.');
    }

    public function destroy(LearnerSkillApplicationRecords $record)
    {
        $this->authorizeOwner($record);
        $record->delete();

        return redirect()->route('sv.p542.index')->with('success', 'Record deleted successfully.');
    }

    private function authorizeOwner(LearnerSkillApplicationRecords $record): void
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
