<?php

namespace App\Http\Controllers;

use App\Models\LearningMediaRightsRecord;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

class LearningMediaRightsRecordController extends Controller
{
    public function index(Request $request): View
    {
        $records = LearningMediaRightsRecord::query()
            ->where('user_id', $request->user()->id)
            ->latest()
            ->paginate(15);

        return view('skillverse.learning_media_rights_records.index', compact('records'));
    }

    public function create(): View
    {
        return view('skillverse.learning_media_rights_records.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request);
        $data['user_id'] = $request->user()->id;
        LearningMediaRightsRecord::create($data);

        return redirect()->route('learning_media_rights_records.index')->with('success', 'Record created successfully.');
    }

    public function edit(Request $request, LearningMediaRightsRecord $record): View
    {
        $this->authorizeOwner($request, $record);
        return view('skillverse.learning_media_rights_records.edit', compact('record'));
    }

    public function update(Request $request, LearningMediaRightsRecord $record): RedirectResponse
    {
        $this->authorizeOwner($request, $record);
        $record->update($this->validated($request));

        return redirect()->route('learning_media_rights_records.index')->with('success', 'Record updated successfully.');
    }

    public function destroy(Request $request, LearningMediaRightsRecord $record): RedirectResponse
    {
        $this->authorizeOwner($request, $record);
        $record->delete();

        return redirect()->route('learning_media_rights_records.index')->with('success', 'Record moved to trash.');
    }

    private function authorizeOwner(Request $request, LearningMediaRightsRecord $record): void
    {
        abort_unless((int) $record->user_id === (int) $request->user()->id, 403);
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'title' => ['required', 'string', 'max:180'],
            'reference_code' => ['nullable', 'string', 'max:80'],
            'status' => ['required', 'in:open,in_review,approved,rejected,completed,on_hold'],
            'due_date' => ['nullable', 'date'],
            'notes' => ['nullable', 'string', 'max:10000'],
        ]);
    }
}
