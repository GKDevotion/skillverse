<?php

namespace App\Http\Controllers;

use App\Models\LearningSessionLongTermApplicationImpactAssessment;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class LearningSessionLongTermApplicationImpactAssessmentController extends Controller
{
    public function index(): View
    {
        $records = LearningSessionLongTermApplicationImpactAssessment::query()->latest()->paginate(15);

        return view('modules.learning_session_long_term_application_impact_assessment.index', compact('records'));
    }

    public function create(): View
    {
        return view('modules.learning_session_long_term_application_impact_assessment.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:180'],
            'description' => ['nullable', 'string'],
        ]);

        $validated['user_id'] = $request->user()->id;
        $record = LearningSessionLongTermApplicationImpactAssessment::create($validated);

        return redirect()->route('learning-session-long-term-application-impact-assessments.show', $record)->with('success', 'Record created successfully.');
    }

    public function show(LearningSessionLongTermApplicationImpactAssessment $record): View
    {
        return view('modules.learning_session_long_term_application_impact_assessment.show', compact('record'));
    }
}
