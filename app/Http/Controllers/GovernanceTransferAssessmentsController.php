<?php

namespace App\Http\Controllers;

use App\Models\GovernanceTransferAssessments;
use Illuminate\Http\Request;

class GovernanceTransferAssessmentsController extends Controller
{
    public function index()
    {
        $records = GovernanceTransferAssessments::where('user_id', auth()->id())->latest()->paginate(15);
        return view('modules.governance-transfer-assessments.index', compact('records'));
    }

    public function create()
    {
        return view('modules.governance-transfer-assessments.form', ['record' => new GovernanceTransferAssessments()]);
    }

    public function store(Request $request)
    {
        GovernanceTransferAssessments::create($this->validated($request) + ['user_id' => auth()->id()]);
        return redirect()->route('governance-transfer-assessments.index')->with('success', 'Transfer assessment created successfully.');
    }

    public function edit(GovernanceTransferAssessments $record)
    {
        $this->authorizeOwner($record);
        return view('modules.governance-transfer-assessments.form', compact('record'));
    }

    public function update(Request $request, GovernanceTransferAssessments $record)
    {
        $this->authorizeOwner($record);
        $record->update($this->validated($request));
        return redirect()->route('governance-transfer-assessments.index')->with('success', 'Transfer assessment updated successfully.');
    }

    public function destroy(GovernanceTransferAssessments $record)
    {
        $this->authorizeOwner($record);
        $record->delete();
        return redirect()->route('governance-transfer-assessments.index')->with('success', 'Transfer assessment deleted successfully.');
    }

    private function authorizeOwner(GovernanceTransferAssessments $record): void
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
