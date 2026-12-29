<?php

namespace App\Http\Controllers;

use App\Models\LearningPathPublicationReview;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class LearningPathPublicationReviewController extends Controller
{
    public function index(Request $request): View
    {
        $records = LearningPathPublicationReview::query()
            ->where('user_id', $request->user()->id)
            ->latest()
            ->paginate(15);

        return view('skillverse.learning_path_publication_reviews.index', compact('records'));
    }

    public function create(): View
    {
        return view('skillverse.learning_path_publication_reviews.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request);
        $data['user_id'] = $request->user()->id;
        LearningPathPublicationReview::create($data);

        return redirect()->route('learning_path_publication_reviews.index')->with('success', 'Record created successfully.');
    }

    public function edit(Request $request, LearningPathPublicationReview $record): View
    {
        $this->authorizeOwner($request, $record);

        return view('skillverse.learning_path_publication_reviews.edit', compact('record'));
    }

    public function update(Request $request, LearningPathPublicationReview $record): RedirectResponse
    {
        $this->authorizeOwner($request, $record);
        $record->update($this->validated($request));

        return redirect()->route('learning_path_publication_reviews.index')->with('success', 'Record updated successfully.');
    }

    public function destroy(Request $request, LearningPathPublicationReview $record): RedirectResponse
    {
        $this->authorizeOwner($request, $record);
        $record->delete();

        return redirect()->route('learning_path_publication_reviews.index')->with('success', 'Record moved to trash.');
    }

    private function authorizeOwner(Request $request, LearningPathPublicationReview $record): void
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
