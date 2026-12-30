<?php

namespace App\Http\Controllers;

use App\Models\CourseModuleRealWorldSkillTransferAssessments;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CourseModuleRealWorldSkillTransferAssessmentsController extends Controller
{
    public function index(): View
    {
        $records = CourseModuleRealWorldSkillTransferAssessments::query()->with('user')->latest()->paginate(15);

        return view('modules.course_module_real_world_skill_transfer_assessments.index', compact('records'));
    }

    public function create(): View
    {
        return view('modules.course_module_real_world_skill_transfer_assessments.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['nullable', 'string', 'max:180'],
            'description' => ['nullable', 'string', 'max:10000'],
        ]);

        $validated['user_id'] = $request->user()->id;
        CourseModuleRealWorldSkillTransferAssessments::create($validated);

        return redirect()->route('course-module-real-world-skill-transfer-assessments.index')
            ->with('success', 'Record created successfully.');
    }

    public function show(CourseModuleRealWorldSkillTransferAssessments $record): View
    {
        return view('modules.course_module_real_world_skill_transfer_assessments.show', compact('record'));
    }
}
