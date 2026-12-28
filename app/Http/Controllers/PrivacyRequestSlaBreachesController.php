<?php

namespace App\Http\Controllers;

use App\Models\PrivacyRequestSlaBreaches;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

class PrivacyRequestSlaBreachesController extends Controller
{
    public function index(): View
    {
        $records = PrivacyRequestSlaBreaches::query()
            ->where('user_id', auth()->id())
            ->latest()
            ->paginate(15);

        return view('privacy-request-sla-breaches.index', compact('records'));
    }

    public function create(): View
    {
        return view('privacy-request-sla-breaches.form', ['record' => new PrivacyRequestSlaBreaches()]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request);
        $data['user_id'] = $request->user()->id;
        PrivacyRequestSlaBreaches::create($data);

        return redirect()->route('privacy_request_sla_breaches.index')->with('success', 'SLA breach created successfully.');
    }

    public function edit(PrivacyRequestSlaBreaches $record): View
    {
        $this->authorizeOwner($record);
        return view('privacy-request-sla-breaches.form', compact('record'));
    }

    public function update(Request $request, PrivacyRequestSlaBreaches $record): RedirectResponse
    {
        $this->authorizeOwner($record);
        $record->update($this->validated($request));

        return redirect()->route('privacy_request_sla_breaches.index')->with('success', 'SLA breach updated successfully.');
    }

    public function destroy(PrivacyRequestSlaBreaches $record): RedirectResponse
    {
        $this->authorizeOwner($record);
        $record->delete();

        return redirect()->route('privacy_request_sla_breaches.index')->with('success', 'SLA breach deleted successfully.');
    }

    private function authorizeOwner(PrivacyRequestSlaBreaches $record): void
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
