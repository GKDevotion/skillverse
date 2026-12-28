<?php

namespace App\Http\Controllers;

use App\Models\PrivacyVendorAssessments;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

class PrivacyVendorAssessmentsController extends Controller
{
    public function index(): View
    {
        $records = PrivacyVendorAssessments::query()
            ->where('user_id', auth()->id())
            ->latest()
            ->paginate(15);

        return view('privacy-vendor-assessments.index', compact('records'));
    }

    public function create(): View
    {
        return view('privacy-vendor-assessments.form', ['record' => new PrivacyVendorAssessments()]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request);
        $data['user_id'] = $request->user()->id;
        PrivacyVendorAssessments::create($data);

        return redirect()->route('privacy_vendor_assessments.index')->with('success', 'Vendor assessment created successfully.');
    }

    public function edit(PrivacyVendorAssessments $record): View
    {
        $this->authorizeOwner($record);

        return view('privacy-vendor-assessments.form', compact('record'));
    }

    public function update(Request $request, PrivacyVendorAssessments $record): RedirectResponse
    {
        $this->authorizeOwner($record);
        $record->update($this->validated($request));

        return redirect()->route('privacy_vendor_assessments.index')->with('success', 'Vendor assessment updated successfully.');
    }

    public function destroy(PrivacyVendorAssessments $record): RedirectResponse
    {
        $this->authorizeOwner($record);
        $record->delete();

        return redirect()->route('privacy_vendor_assessments.index')->with('success', 'Vendor assessment deleted successfully.');
    }

    private function authorizeOwner(PrivacyVendorAssessments $record): void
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
