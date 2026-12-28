<?php

namespace App\Http\Controllers;

use App\Models\GovernanceObjectionRequests;
use Illuminate\Http\Request;

class GovernanceObjectionRequestsController extends Controller
{
    public function index()
    {
        $records = GovernanceObjectionRequests::where('user_id', auth()->id())->latest()->paginate(15);
        return view('modules.governance-objection-requests.index', compact('records'));
    }

    public function create()
    {
        return view('modules.governance-objection-requests.form', ['record' => new GovernanceObjectionRequests()]);
    }

    public function store(Request $request)
    {
        GovernanceObjectionRequests::create($this->validated($request) + ['user_id' => auth()->id()]);
        return redirect()->route('governance-objection-requests.index')->with('success', 'Objection request created successfully.');
    }

    public function edit(GovernanceObjectionRequests $record)
    {
        $this->authorizeOwner($record);
        return view('modules.governance-objection-requests.form', compact('record'));
    }

    public function update(Request $request, GovernanceObjectionRequests $record)
    {
        $this->authorizeOwner($record);
        $record->update($this->validated($request));
        return redirect()->route('governance-objection-requests.index')->with('success', 'Objection request updated successfully.');
    }

    public function destroy(GovernanceObjectionRequests $record)
    {
        $this->authorizeOwner($record);
        $record->delete();
        return redirect()->route('governance-objection-requests.index')->with('success', 'Objection request deleted successfully.');
    }

    private function authorizeOwner(GovernanceObjectionRequests $record): void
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
