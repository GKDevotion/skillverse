<?php

namespace App\Http\Controllers;

use App\Models\PrivacyImpactActions;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

class PrivacyImpactActionsController extends Controller
{
    public function index(): View
    {
        $records = PrivacyImpactActions::query()
            ->where('user_id', auth()->id())
            ->latest()
            ->paginate(15);

        return view('privacy-impact-actions.index', compact('records'));
    }

    public function create(): View
    {
        return view('privacy-impact-actions.form', ['record' => new PrivacyImpactActions()]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request);
        $data['user_id'] = $request->user()->id;
        PrivacyImpactActions::create($data);

        return redirect()->route('privacy_impact_actions.index')->with('success', 'Impact action created successfully.');
    }

    public function edit(PrivacyImpactActions $record): View
    {
        $this->authorizeOwner($record);

        return view('privacy-impact-actions.form', compact('record'));
    }

    public function update(Request $request, PrivacyImpactActions $record): RedirectResponse
    {
        $this->authorizeOwner($record);
        $record->update($this->validated($request));

        return redirect()->route('privacy_impact_actions.index')->with('success', 'Impact action updated successfully.');
    }

    public function destroy(PrivacyImpactActions $record): RedirectResponse
    {
        $this->authorizeOwner($record);
        $record->delete();

        return redirect()->route('privacy_impact_actions.index')->with('success', 'Impact action deleted successfully.');
    }

    private function authorizeOwner(PrivacyImpactActions $record): void
    {
        abort_unless((int) $record->user_id === (int) auth()->id(), 404);
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'title' => ['required', 'string', 'max:180'],
            'reference_code' => ['nullable', 'string', 'max:80'],
            'status' => ['required', 'in:Open,In Progress,Completed,On Hold'],
            'due_date' => ['nullable', 'date'],
            'notes' => ['nullable', 'string', 'max:5000'],
        ]);
    }
}
