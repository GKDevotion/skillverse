<?php

namespace App\Http\Controllers;

use App\Models\GovernanceErasureRequests;
use Illuminate\Http\Request;

class GovernanceErasureRequestsController extends Controller
{
    public function index()
    {
        $records = GovernanceErasureRequests::where('user_id', auth()->id())->latest()->paginate(15);
        return view('modules.governance-erasure-requests.index', compact('records'));
    }

    public function create()
    {
        return view('modules.governance-erasure-requests.form', ['record' => new GovernanceErasureRequests()]);
    }

    public function store(Request $request)
    {
        GovernanceErasureRequests::create($this->validated($request) + ['user_id' => auth()->id()]);
        return redirect()->route('governance-erasure-requests.index')->with('success', 'Erasure request created successfully.');
    }

    public function edit(GovernanceErasureRequests $record)
    {
        $this->authorizeOwner($record);
        return view('modules.governance-erasure-requests.form', compact('record'));
    }

    public function update(Request $request, GovernanceErasureRequests $record)
    {
        $this->authorizeOwner($record);
        $record->update($this->validated($request));
        return redirect()->route('governance-erasure-requests.index')->with('success', 'Erasure request updated successfully.');
    }

    public function destroy(GovernanceErasureRequests $record)
    {
        $this->authorizeOwner($record);
        $record->delete();
        return redirect()->route('governance-erasure-requests.index')->with('success', 'Erasure request deleted successfully.');
    }

    private function authorizeOwner(GovernanceErasureRequests $record): void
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
