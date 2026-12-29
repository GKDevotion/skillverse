<?php

namespace App\Http\Controllers;

use App\Models\LearnerLearningTransferConfidenceReview;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LearnerLearningTransferConfidenceReviewController extends Controller
{
    public function index()
    {
        $records = LearnerLearningTransferConfidenceReview::where('user_id', Auth::id())
            ->latest()->paginate(15);

        return view('modules.learner_learning_transfer_confidence_reviews.index', compact('records'));
    }

    public function create()
    {
        return view('modules.learner_learning_transfer_confidence_reviews.form', ['record' => new LearnerLearningTransferConfidenceReview()]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:180'],
            'reference_code' => ['nullable', 'string', 'max:80'],
            'status' => ['required', 'in:pending,in_progress,completed,on_hold'],
            'review_date' => ['nullable', 'date'],
            'notes' => ['nullable', 'string', 'max:5000'],
        ]);
        $data['user_id'] = Auth::id();
        LearnerLearningTransferConfidenceReview::create($data);

        return redirect()->route('sv.p666.index')->with('success', 'Record created successfully.');
    }

    public function show(LearnerLearningTransferConfidenceReview $record)
    {
        abort_unless($record->user_id === Auth::id(), 403);
        return view('modules.learner_learning_transfer_confidence_reviews.show', compact('record'));
    }

    public function edit(LearnerLearningTransferConfidenceReview $record)
    {
        abort_unless($record->user_id === Auth::id(), 403);
        return view('modules.learner_learning_transfer_confidence_reviews.form', compact('record'));
    }

    public function update(Request $request, LearnerLearningTransferConfidenceReview $record)
    {
        abort_unless($record->user_id === Auth::id(), 403);
        $data = $request->validate([
            'title' => ['required', 'string', 'max:180'],
            'reference_code' => ['nullable', 'string', 'max:80'],
            'status' => ['required', 'in:pending,in_progress,completed,on_hold'],
            'review_date' => ['nullable', 'date'],
            'notes' => ['nullable', 'string', 'max:5000'],
        ]);
        $record->update($data);

        return redirect()->route('sv.p666.index')->with('success', 'Record updated successfully.');
    }

    public function destroy(LearnerLearningTransferConfidenceReview $record)
    {
        abort_unless($record->user_id === Auth::id(), 403);
        $record->delete();

        return redirect()->route('sv.p666.index')->with('success', 'Record deleted successfully.');
    }
}
