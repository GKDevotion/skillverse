<?php

namespace App\Http\Controllers;

use App\Models\LearningResourcePracticalAccessibilityReview;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LearningResourcePracticalAccessibilityReviewController extends Controller
{
    public function index()
    {
        $records = LearningResourcePracticalAccessibilityReview::query()
            ->where('user_id', Auth::id())
            ->latest()
            ->paginate(15);

        return view('modules.learning_resource_practical_accessibility_reviews.index', compact('records'));
    }

    public function create()
    {
        return view('modules.learning_resource_practical_accessibility_reviews.form', ['record' => new LearningResourcePracticalAccessibilityReview()]);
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
        LearningResourcePracticalAccessibilityReview::create($data);

        return redirect()->route('sv.p688.index')
            ->with('success', 'Record created successfully.');
    }

    public function show(LearningResourcePracticalAccessibilityReview $record)
    {
        abort_unless($record->user_id === Auth::id(), 403);

        return view('modules.learning_resource_practical_accessibility_reviews.show', compact('record'));
    }

    public function edit(LearningResourcePracticalAccessibilityReview $record)
    {
        abort_unless($record->user_id === Auth::id(), 403);

        return view('modules.learning_resource_practical_accessibility_reviews.form', compact('record'));
    }

    public function update(Request $request, LearningResourcePracticalAccessibilityReview $record)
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

        return redirect()->route('sv.p688.index')
            ->with('success', 'Record updated successfully.');
    }

    public function destroy(LearningResourcePracticalAccessibilityReview $record)
    {
        abort_unless($record->user_id === Auth::id(), 403);
        $record->delete();

        return redirect()->route('sv.p688.index')
            ->with('success', 'Record deleted successfully.');
    }
}
