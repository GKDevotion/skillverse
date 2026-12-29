<?php

namespace App\Http\Controllers;

use App\Models\EditorialReviewQueue;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

class EditorialReviewQueueController extends Controller
{
    public function index(Request $request): View
    {
        $records = EditorialReviewQueue::query()
            ->where('user_id', $request->user()->id)
            ->latest()
            ->paginate(15);

        return view('skillverse.editorial_review_queue.index', compact('records'));
    }

    public function create(): View
    {
        return view('skillverse.editorial_review_queue.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request);
        $data['user_id'] = $request->user()->id;
        EditorialReviewQueue::create($data);

        return redirect()->route('editorial_review_queue.index')->with('success', 'Record created successfully.');
    }

    public function edit(Request $request, EditorialReviewQueue $record): View
    {
        $this->authorizeOwner($request, $record);
        return view('skillverse.editorial_review_queue.edit', compact('record'));
    }

    public function update(Request $request, EditorialReviewQueue $record): RedirectResponse
    {
        $this->authorizeOwner($request, $record);
        $record->update($this->validated($request));

        return redirect()->route('editorial_review_queue.index')->with('success', 'Record updated successfully.');
    }

    public function destroy(Request $request, EditorialReviewQueue $record): RedirectResponse
    {
        $this->authorizeOwner($request, $record);
        $record->delete();

        return redirect()->route('editorial_review_queue.index')->with('success', 'Record moved to trash.');
    }

    private function authorizeOwner(Request $request, EditorialReviewQueue $record): void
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
