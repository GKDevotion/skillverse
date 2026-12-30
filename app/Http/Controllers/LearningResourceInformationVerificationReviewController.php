<?php

namespace App\Http\Controllers;

use App\Models\LearningResourceInformationVerificationReview;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LearningResourceInformationVerificationReviewController extends Controller
{
    public function index()
    {
        $records = LearningResourceInformationVerificationReview::latest()->paginate(15);
        return view('modules.learning_resource_information_verification_reviews.index', compact('records'));
    }

    public function create()
    {
        return view('modules.learning_resource_information_verification_reviews.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:180'],
            'description' => ['nullable', 'string'],
        ]);

        LearningResourceInformationVerificationReview::create($validated + [
            'user_id' => Auth::id(),
            'status' => 'pending',
        ]);

        return redirect()->route('learning-resource-information-verification-reviews.index')
            ->with('success', 'Record created successfully.');
    }

    public function show(LearningResourceInformationVerificationReview $record)
    {
        return view('modules.learning_resource_information_verification_reviews.show', compact('record'));
    }
}
