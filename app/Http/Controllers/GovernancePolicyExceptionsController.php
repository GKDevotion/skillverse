<?php

namespace App\Http\Controllers;

use App\Models\GovernancePolicyExceptions;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class GovernancePolicyExceptionsController extends Controller
{
    public function index()
    {
        $records = GovernancePolicyExceptions::where('user_id', auth()->id())->latest()->paginate(15);
        return view('modules.governance-policy-exceptions.index', compact('records'));
    }

    public function create()
    {
        return view('modules.governance-policy-exceptions.form', ['record' => new GovernancePolicyExceptions()]);
    }

    public function store(Request $request)
    {
        GovernancePolicyExceptions::create($this->validated($request) + ['user_id' => auth()->id()]);
        return redirect()->route('governance-policy-exceptions.index')->with('success', 'Policy exception created successfully.');
    }

    public function edit(GovernancePolicyExceptions $record)
    {
        $this->authorizeOwner($record);
        return view('modules.governance-policy-exceptions.form', compact('record'));
    }

    public function update(Request $request, GovernancePolicyExceptions $record)
    {
        $this->authorizeOwner($record);
        $record->update($this->validated($request));
        return redirect()->route('governance-policy-exceptions.index')->with('success', 'Policy exception updated successfully.');
    }

    public function destroy(GovernancePolicyExceptions $record)
    {
        $this->authorizeOwner($record);
        $record->delete();
        return redirect()->route('governance-policy-exceptions.index')->with('success', 'Policy exception deleted successfully.');
    }

    private function authorizeOwner(GovernancePolicyExceptions $record): void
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
