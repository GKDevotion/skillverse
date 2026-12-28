<?php

namespace App\Http\Controllers;

use App\Models\GovernanceSubjectRequests;
use Illuminate\Http\Request;

class GovernanceSubjectRequestsController extends Controller
{
    public function index()
    {
        $records = GovernanceSubjectRequests::where('user_id', auth()->id())->latest()->paginate(15);

        return view('modules.governance-subject-requests.index', compact('records'));
    }

    public function create()
    {
        return view('modules.governance-subject-requests.form', ['record' => new GovernanceSubjectRequests()]);
    }

    public function store(Request $request)
    {
        GovernanceSubjectRequests::create($this->validated($request) + ['user_id' => auth()->id()]);

        return redirect()->route('governance-subject-requests.index')->with('success', 'Data subject request created successfully.');
    }

    public function edit(GovernanceSubjectRequests $record)
    {
        $this->authorizeOwner($record);

        return view('modules.governance-subject-requests.form', compact('record'));
    }

    public function update(Request $request, GovernanceSubjectRequests $record)
    {
        $this->authorizeOwner($record);
        $record->update($this->validated($request));

        return redirect()->route('governance-subject-requests.index')->with('success', 'Data subject request updated successfully.');
    }

    public function destroy(GovernanceSubjectRequests $record)
    {
        $this->authorizeOwner($record);
        $record->delete();

        return redirect()->route('governance-subject-requests.index')->with('success', 'Data subject request deleted successfully.');
    }

    private function authorizeOwner(GovernanceSubjectRequests $record): void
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
