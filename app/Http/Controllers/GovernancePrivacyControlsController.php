<?php

namespace App\Http\Controllers;

use App\Models\GovernancePrivacyControls;
use Illuminate\Http\Request;

class GovernancePrivacyControlsController extends Controller
{
    public function index()
    {
        $records = GovernancePrivacyControls::where('user_id', auth()->id())->latest()->paginate(15);
        return view('modules.governance-privacy-controls.index', compact('records'));
    }

    public function create()
    {
        return view('modules.governance-privacy-controls.form', ['record' => new GovernancePrivacyControls()]);
    }

    public function store(Request $request)
    {
        GovernancePrivacyControls::create($this->validated($request) + ['user_id' => auth()->id()]);
        return redirect()->route('governance-privacy-controls.index')->with('success', 'Privacy control created successfully.');
    }

    public function edit(GovernancePrivacyControls $record)
    {
        $this->authorizeOwner($record);
        return view('modules.governance-privacy-controls.form', compact('record'));
    }

    public function update(Request $request, GovernancePrivacyControls $record)
    {
        $this->authorizeOwner($record);
        $record->update($this->validated($request));
        return redirect()->route('governance-privacy-controls.index')->with('success', 'Privacy control updated successfully.');
    }

    public function destroy(GovernancePrivacyControls $record)
    {
        $this->authorizeOwner($record);
        $record->delete();
        return redirect()->route('governance-privacy-controls.index')->with('success', 'Privacy control deleted successfully.');
    }

    private function authorizeOwner(GovernancePrivacyControls $record): void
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
