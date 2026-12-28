<?php

namespace App\Http\Controllers;

use App\Models\GovernancePolicyAttestations;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class GovernancePolicyAttestationsController extends Controller
{
    public function index()
    {
        $records = GovernancePolicyAttestations::where('user_id', auth()->id())->latest()->paginate(15);
        return view('modules.governance-policy-attestations.index', compact('records'));
    }

    public function create()
    {
        return view('modules.governance-policy-attestations.form', ['record' => new GovernancePolicyAttestations()]);
    }

    public function store(Request $request)
    {
        GovernancePolicyAttestations::create($this->validated($request) + ['user_id' => auth()->id()]);
        return redirect()->route('governance-policy-attestations.index')->with('success', 'Policy attestation created successfully.');
    }

    public function edit(GovernancePolicyAttestations $record)
    {
        $this->authorizeOwner($record);
        return view('modules.governance-policy-attestations.form', compact('record'));
    }

    public function update(Request $request, GovernancePolicyAttestations $record)
    {
        $this->authorizeOwner($record);
        $record->update($this->validated($request));
        return redirect()->route('governance-policy-attestations.index')->with('success', 'Policy attestation updated successfully.');
    }

    public function destroy(GovernancePolicyAttestations $record)
    {
        $this->authorizeOwner($record);
        $record->delete();
        return redirect()->route('governance-policy-attestations.index')->with('success', 'Policy attestation deleted successfully.');
    }

    private function authorizeOwner(GovernancePolicyAttestations $record): void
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
