<?php

namespace App\Http\Controllers;

use App\Models\CourseProfessionalPortfolioOutcomeVerificationReview;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CourseProfessionalPortfolioOutcomeVerificationReviewController extends Controller
{
    public function index(): View
    {
        $records = CourseProfessionalPortfolioOutcomeVerificationReview::query()->latest()->paginate(15);

        return view('modules.course_professional_portfolio_outcome_verification_review.index', compact('records'));
    }

    public function create(): View
    {
        return view('modules.course_professional_portfolio_outcome_verification_review.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:180'],
            'description' => ['nullable', 'string'],
        ]);

        $validated['user_id'] = $request->user()->id;
        $record = CourseProfessionalPortfolioOutcomeVerificationReview::create($validated);

        return redirect()->route('course-professional-portfolio-outcome-verification-reviews.show', $record)->with('success', 'Record created successfully.');
    }

    public function show(CourseProfessionalPortfolioOutcomeVerificationReview $record): View
    {
        return view('modules.course_professional_portfolio_outcome_verification_review.show', compact('record'));
    }
}
