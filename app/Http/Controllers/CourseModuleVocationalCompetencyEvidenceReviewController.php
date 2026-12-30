<?php

namespace App\Http\Controllers;

use App\Models\CourseModuleVocationalCompetencyEvidenceReview;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CourseModuleVocationalCompetencyEvidenceReviewController extends Controller
{
    public function index()
    {
        $records = CourseModuleVocationalCompetencyEvidenceReview::latest()->paginate(15);
        return view('modules.course_module_vocational_competency_evidence_reviews.index', compact('records'));
    }

    public function create()
    {
        return view('modules.course_module_vocational_competency_evidence_reviews.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:180'],
            'description' => ['nullable', 'string'],
        ]);

        CourseModuleVocationalCompetencyEvidenceReview::create($validated + [
            'user_id' => Auth::id(),
            'status' => 'pending',
        ]);

        return redirect()->route('course-module-vocational-competency-evidence-reviews.index')
            ->with('success', 'Record created successfully.');
    }

    public function show(CourseModuleVocationalCompetencyEvidenceReview $record)
    {
        return view('modules.course_module_vocational_competency_evidence_reviews.show', compact('record'));
    }
}
