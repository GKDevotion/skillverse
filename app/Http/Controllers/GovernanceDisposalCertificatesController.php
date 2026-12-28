<?php

namespace App\Http\Controllers;

use App\Models\GovernanceDisposalCertificates;
use Illuminate\Http\Request;

class GovernanceDisposalCertificatesController extends Controller
{
    public function index()
    {
        $records = GovernanceDisposalCertificates::where('user_id', auth()->id())->latest()->paginate(15);

        return view('modules.governance-disposal-certificates.index', compact('records'));
    }

    public function create()
    {
        return view('modules.governance-disposal-certificates.form', ['record' => new GovernanceDisposalCertificates()]);
    }

    public function store(Request $request)
    {
        GovernanceDisposalCertificates::create($this->validated($request) + ['user_id' => auth()->id()]);

        return redirect()->route('governance-disposal-certificates.index')->with('success', 'Disposal certificate created successfully.');
    }

    public function edit(GovernanceDisposalCertificates $record)
    {
        $this->authorizeOwner($record);

        return view('modules.governance-disposal-certificates.form', compact('record'));
    }

    public function update(Request $request, GovernanceDisposalCertificates $record)
    {
        $this->authorizeOwner($record);
        $record->update($this->validated($request));

        return redirect()->route('governance-disposal-certificates.index')->with('success', 'Disposal certificate updated successfully.');
    }

    public function destroy(GovernanceDisposalCertificates $record)
    {
        $this->authorizeOwner($record);
        $record->delete();

        return redirect()->route('governance-disposal-certificates.index')->with('success', 'Disposal certificate deleted successfully.');
    }

    private function authorizeOwner(GovernanceDisposalCertificates $record): void
    {
        abort_unless((int) $record->user_id === (int) auth()->id(), 403);
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'title' => ['required', 'string', 'max:180'],
            'reference_code' => ['nullable', 'string', 'max:80'],
            'status' => ['required', 'in:draft,in_review,approved,rejected,closed'],
            'owner_name' => ['nullable', 'string', 'max:120'],
            'due_date' => ['nullable', 'date'],
            'description' => ['nullable', 'string', 'max:5000'],
            'resolution' => ['nullable', 'string', 'max:5000'],
        ]);
    }
}
