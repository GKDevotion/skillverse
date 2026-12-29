<?php

namespace App\Http\Controllers;

use App\Models\ContentVersionHistory;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class ContentVersionHistoryController extends Controller
{
    public function index(Request $request): View
    {
        $records = ContentVersionHistory::query()
            ->where('user_id', $request->user()->id)
            ->latest()
            ->paginate(15);

        return view('skillverse.content_version_histories.index', compact('records'));
    }

    public function create(): View
    {
        return view('skillverse.content_version_histories.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request);
        $data['user_id'] = $request->user()->id;
        ContentVersionHistory::create($data);

        return redirect()->route('content_version_histories.index')->with('success', 'Record created successfully.');
    }

    public function edit(Request $request, ContentVersionHistory $record): View
    {
        $this->authorizeOwner($request, $record);

        return view('skillverse.content_version_histories.edit', compact('record'));
    }

    public function update(Request $request, ContentVersionHistory $record): RedirectResponse
    {
        $this->authorizeOwner($request, $record);
        $record->update($this->validated($request));

        return redirect()->route('content_version_histories.index')->with('success', 'Record updated successfully.');
    }

    public function destroy(Request $request, ContentVersionHistory $record): RedirectResponse
    {
        $this->authorizeOwner($request, $record);
        $record->delete();

        return redirect()->route('content_version_histories.index')->with('success', 'Record moved to trash.');
    }

    private function authorizeOwner(Request $request, ContentVersionHistory $record): void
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
