<?php

namespace App\Http\Controllers;

use App\Models\GovernanceControlEvidence;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class GovernanceControlEvidenceController extends Controller
{
    public function index()
    {
        $records = GovernanceControlEvidence::where('user_id', auth()->id())->latest()->paginate(15);
        return view('modules.governance-control-evidence.index', compact('records'));
    }

    public function create()
    {
        return view('modules.governance-control-evidence.form', ['record' => new GovernanceControlEvidence()]);
    }

    public function store(Request $request)
    {
        GovernanceControlEvidence::create($this->validated($request) + ['user_id' => auth()->id()]);
        return redirect()->route('governance-control-evidence.index')->with('success', 'Control evidence created successfully.');
    }

    public function edit(GovernanceControlEvidence $record)
    {
        $this->authorizeOwner($record);
        return view('modules.governance-control-evidence.form', compact('record'));
    }

    public function update(Request $request, GovernanceControlEvidence $record)
    {
        $this->authorizeOwner($record);
        $record->update($this->validated($request));
        return redirect()->route('governance-control-evidence.index')->with('success', 'Control evidence updated successfully.');
    }

    public function destroy(GovernanceControlEvidence $record)
    {
        $this->authorizeOwner($record);
        $record->delete();
        return redirect()->route('governance-control-evidence.index')->with('success', 'Control evidence deleted successfully.');
    }

    private function authorizeOwner(GovernanceControlEvidence $record): void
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
