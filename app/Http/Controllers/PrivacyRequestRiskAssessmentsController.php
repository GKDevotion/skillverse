<?php

namespace App\Http\Controllers;

use App\Models\PrivacyRequestRiskAssessments;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

class PrivacyRequestRiskAssessmentsController extends Controller
{
    public function index(): View
    {
        $records = PrivacyRequestRiskAssessments::query()
            ->where('user_id', auth()->id())
            ->latest()
            ->paginate(15);

        return view('privacy-request-risk-assessments.index', compact('records'));
    }

    public function create(): View
    {
        return view('privacy-request-risk-assessments.form', ['record' => new PrivacyRequestRiskAssessments()]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request);
        $data['user_id'] = $request->user()->id;
        PrivacyRequestRiskAssessments::create($data);

        return redirect()->route('privacy_request_risk_assessments.index')->with('success', 'Risk assessment created successfully.');
    }

    public function edit(PrivacyRequestRiskAssessments $record): View
    {
        $this->authorizeOwner($record);
        return view('privacy-request-risk-assessments.form', compact('record'));
    }

    public function update(Request $request, PrivacyRequestRiskAssessments $record): RedirectResponse
    {
        $this->authorizeOwner($record);
        $record->update($this->validated($request));

        return redirect()->route('privacy_request_risk_assessments.index')->with('success', 'Risk assessment updated successfully.');
    }

    public function destroy(PrivacyRequestRiskAssessments $record): RedirectResponse
    {
        $this->authorizeOwner($record);
        $record->delete();

        return redirect()->route('privacy_request_risk_assessments.index')->with('success', 'Risk assessment deleted successfully.');
    }

    private function authorizeOwner(PrivacyRequestRiskAssessments $record): void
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
