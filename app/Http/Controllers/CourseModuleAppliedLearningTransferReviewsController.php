<?php

namespace App\Http\Controllers;

use App\Models\CourseModuleAppliedLearningTransferReviews;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CourseModuleAppliedLearningTransferReviewsController extends Controller
{
    public function index(): View
    {
        $records = CourseModuleAppliedLearningTransferReviews::query()
            ->with('user')
            ->latest()
            ->paginate(15);

        return view('modules.course_module_applied_learning_transfer_reviews.index', compact('records'));
    }

    public function create(): View
    {
        return view('modules.course_module_applied_learning_transfer_reviews.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['nullable', 'string', 'max:180'],
            'description' => ['nullable', 'string', 'max:10000'],
        ]);

        $validated['user_id'] = $request->user()->id;
        CourseModuleAppliedLearningTransferReviews::create($validated);

        return redirect()->route('course-module-applied-learning-transfer-reviews.index')
            ->with('success', 'Record created successfully.');
    }

    public function show(CourseModuleAppliedLearningTransferReviews $record): View
    {
        return view('modules.course_module_applied_learning_transfer_reviews.show', compact('record'));
    }
}
