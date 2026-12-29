<?php

namespace App\Http\Controllers;

use App\Models\ContentTranslationReview;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class ContentTranslationReviewController extends Controller
{
    public function index(Request $request): View
    {
        $records = ContentTranslationReview::query()
            ->where('user_id', $request->user()->id)
            ->latest()
            ->paginate(15);

        return view('skillverse.content_translation_reviews.index', compact('records'));
    }

    public function create(): View
    {
        return view('skillverse.content_translation_reviews.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request);
        $data['user_id'] = $request->user()->id;
        ContentTranslationReview::create($data);

        return redirect()->route('content_translation_reviews.index')->with('success', 'Record created successfully.');
    }

    public function edit(Request $request, ContentTranslationReview $record): View
    {
        $this->authorizeOwner($request, $record);

        return view('skillverse.content_translation_reviews.edit', compact('record'));
    }

    public function update(Request $request, ContentTranslationReview $record): RedirectResponse
    {
        $this->authorizeOwner($request, $record);
        $record->update($this->validated($request));

        return redirect()->route('content_translation_reviews.index')->with('success', 'Record updated successfully.');
    }

    public function destroy(Request $request, ContentTranslationReview $record): RedirectResponse
    {
        $this->authorizeOwner($request, $record);
        $record->delete();

        return redirect()->route('content_translation_reviews.index')->with('success', 'Record moved to trash.');
    }

    private function authorizeOwner(Request $request, ContentTranslationReview $record): void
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
