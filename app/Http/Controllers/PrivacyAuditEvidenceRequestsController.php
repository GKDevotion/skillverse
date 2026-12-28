<?php

namespace App\Http\Controllers;

use App\Models\PrivacyAuditEvidenceRequests;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

class PrivacyAuditEvidenceRequestsController extends Controller
{
    public function index(): View
    {
        $records = PrivacyAuditEvidenceRequests::where('user_id', auth()->id())->latest()->paginate(15);
        return view('privacy-audit-evidence-requests.index', compact('records'));
    }

    public function create(): View
    {
        return view('privacy-audit-evidence-requests.form', ['record' => new PrivacyAuditEvidenceRequests()]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request);
        $data['user_id'] = $request->user()->id;
        PrivacyAuditEvidenceRequests::create($data);
        return redirect()->route('privacy_audit_evidence_requests.index')->with('success', 'Evidence request created successfully.');
    }

    public function edit(PrivacyAuditEvidenceRequests $record): View
    {
        $this->authorizeOwner($record);
        return view('privacy-audit-evidence-requests.form', compact('record'));
    }

    public function update(Request $request, PrivacyAuditEvidenceRequests $record): RedirectResponse
    {
        $this->authorizeOwner($record);
        $record->update($this->validated($request));
        return redirect()->route('privacy_audit_evidence_requests.index')->with('success', 'Evidence request updated successfully.');
    }

    public function destroy(PrivacyAuditEvidenceRequests $record): RedirectResponse
    {
        $this->authorizeOwner($record);
        $record->delete();
        return redirect()->route('privacy_audit_evidence_requests.index')->with('success', 'Evidence request deleted successfully.');
    }

    private function authorizeOwner(PrivacyAuditEvidenceRequests $record): void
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
