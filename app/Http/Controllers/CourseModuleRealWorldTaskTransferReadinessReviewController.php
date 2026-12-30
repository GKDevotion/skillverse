<?php

namespace App\Http\Controllers;

use App\Models\CourseModuleRealWorldTaskTransferReadinessReview;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CourseModuleRealWorldTaskTransferReadinessReviewController extends Controller
{
    public function index(): View
    {
        $records = CourseModuleRealWorldTaskTransferReadinessReview::query()->latest()->paginate(15);

        return view('modules.course_module_real_world_task_transfer_readiness_review.index', compact('records'));
    }

    public function create(): View
    {
        return view('modules.course_module_real_world_task_transfer_readiness_review.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:180'],
            'description' => ['nullable', 'string'],
        ]);

        $validated['user_id'] = $request->user()->id;
        $record = CourseModuleRealWorldTaskTransferReadinessReview::create($validated);

        return redirect()->route('course-module-real-world-task-transfer-readiness-reviews.show', $record)->with('success', 'Record created successfully.');
    }

    public function show(CourseModuleRealWorldTaskTransferReadinessReview $record): View
    {
        return view('modules.course_module_real_world_task_transfer_readiness_review.show', compact('record'));
    }
}
