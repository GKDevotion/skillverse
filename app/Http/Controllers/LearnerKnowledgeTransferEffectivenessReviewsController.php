<?php

namespace App\Http\Controllers;

use App\Models\LearnerKnowledgeTransferEffectivenessReviews;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class LearnerKnowledgeTransferEffectivenessReviewsController extends Controller
{
    public function index(): View
    {
        $records = LearnerKnowledgeTransferEffectivenessReviews::query()
            ->where('user_id', auth()->id())
            ->latest()
            ->paginate(15);

        return view('modules.learner_knowledge_transfer_effectiveness_reviews.index', compact('records'));
    }

    public function create(): View
    {
        return view('modules.learner_knowledge_transfer_effectiveness_reviews.form', ['record' => new LearnerKnowledgeTransferEffectivenessReviews()]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request);
        $data['user_id'] = $request->user()->id;
        LearnerKnowledgeTransferEffectivenessReviews::create($data);

        return redirect()->route('sv.p651.index')->with('success', 'Record created successfully.');
    }

    public function edit(LearnerKnowledgeTransferEffectivenessReviews $record): View
    {
        $this->authorizeOwner($record);
        return view('modules.learner_knowledge_transfer_effectiveness_reviews.form', compact('record'));
    }

    public function update(Request $request, LearnerKnowledgeTransferEffectivenessReviews $record): RedirectResponse
    {
        $this->authorizeOwner($record);
        $record->update($this->validated($request));

        return redirect()->route('sv.p651.index')->with('success', 'Record updated successfully.');
    }

    public function destroy(LearnerKnowledgeTransferEffectivenessReviews $record): RedirectResponse
    {
        $this->authorizeOwner($record);
        $record->delete();

        return redirect()->route('sv.p651.index')->with('success', 'Record deleted successfully.');
    }

    private function authorizeOwner(LearnerKnowledgeTransferEffectivenessReviews $record): void
    {
        abort_unless((int) $record->user_id === (int) auth()->id(), 403);
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'title' => ['required', 'string', 'max:180'],
            'reference_code' => ['nullable', 'string', 'max:80'],
            'status' => ['required', 'in:pending,in_review,completed,on_hold'],
            'reviewed_on' => ['nullable', 'date'],
            'due_on' => ['nullable', 'date'],
            'notes' => ['nullable', 'string', 'max:5000'],
        ]);
    }
}
