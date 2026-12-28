<?php

namespace App\Http\Controllers;

use App\Models\PrivacyTrainingAssessments;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

class PrivacyTrainingAssessmentsController extends Controller
{
    public function index(): View
    {
        $records = PrivacyTrainingAssessments::where('user_id', auth()->id())->latest()->paginate(15);
        return view('privacy-training-assessments.index', compact('records'));
    }

    public function create(): View
    {
        return view('privacy-training-assessments.form', ['record' => new PrivacyTrainingAssessments()]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request);
        $data['user_id'] = $request->user()->id;
        PrivacyTrainingAssessments::create($data);
        return redirect()->route('privacy_training_assessments.index')->with('success', 'Training assessment created successfully.');
    }

    public function edit(PrivacyTrainingAssessments $record): View
    {
        $this->authorizeOwner($record);
        return view('privacy-training-assessments.form', compact('record'));
    }

    public function update(Request $request, PrivacyTrainingAssessments $record): RedirectResponse
    {
        $this->authorizeOwner($record);
        $record->update($this->validated($request));
        return redirect()->route('privacy_training_assessments.index')->with('success', 'Training assessment updated successfully.');
    }

    public function destroy(PrivacyTrainingAssessments $record): RedirectResponse
    {
        $this->authorizeOwner($record);
        $record->delete();
        return redirect()->route('privacy_training_assessments.index')->with('success', 'Training assessment deleted successfully.');
    }

    private function authorizeOwner(PrivacyTrainingAssessments $record): void
    {
        abort_unless((int) $record->user_id === (int) auth()->id(), 404);
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'title' => ['required', 'string', 'max:180'],
            'reference_code' => ['nullable', 'string', 'max:80'],
            'status' => ['required', 'in:Open,In Progress,Completed,On Hold'],
            'due_date' => ['nullable', 'date'],
            'notes' => ['nullable', 'string', 'max:5000'],
        ]);
    }
}
