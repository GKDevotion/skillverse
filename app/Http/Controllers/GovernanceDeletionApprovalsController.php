<?php

namespace App\Http\Controllers;

use App\Models\GovernanceDeletionApprovals;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class GovernanceDeletionApprovalsController extends Controller
{
    public function index()
    {
        $records = GovernanceDeletionApprovals::where('user_id', auth()->id())->latest()->paginate(15);
        return view('modules.governance-deletion-approvals.index', compact('records'));
    }

    public function create()
    {
        return view('modules.governance-deletion-approvals.form', ['record' => new GovernanceDeletionApprovals()]);
    }

    public function store(Request $request)
    {
        GovernanceDeletionApprovals::create($this->validated($request) + ['user_id' => auth()->id()]);
        return redirect()->route('governance-deletion-approvals.index')->with('success', 'Deletion approval created successfully.');
    }

    public function edit(GovernanceDeletionApprovals $record)
    {
        $this->authorizeOwner($record);
        return view('modules.governance-deletion-approvals.form', compact('record'));
    }

    public function update(Request $request, GovernanceDeletionApprovals $record)
    {
        $this->authorizeOwner($record);
        $record->update($this->validated($request));
        return redirect()->route('governance-deletion-approvals.index')->with('success', 'Deletion approval updated successfully.');
    }

    public function destroy(GovernanceDeletionApprovals $record)
    {
        $this->authorizeOwner($record);
        $record->delete();
        return redirect()->route('governance-deletion-approvals.index')->with('success', 'Deletion approval deleted successfully.');
    }

    private function authorizeOwner(GovernanceDeletionApprovals $record): void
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
