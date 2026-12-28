<?php

namespace App\Http\Controllers;

use App\Models\PrivacyRequestFulfilments;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

class PrivacyRequestFulfilmentsController extends Controller
{
    public function index(): View
    {
        $records = PrivacyRequestFulfilments::query()
            ->where('user_id', auth()->id())
            ->latest()
            ->paginate(15);

        return view('privacy-request-fulfilments.index', compact('records'));
    }

    public function create(): View
    {
        return view('privacy-request-fulfilments.form', ['record' => new PrivacyRequestFulfilments()]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request);
        $data['user_id'] = $request->user()->id;
        PrivacyRequestFulfilments::create($data);

        return redirect()->route('privacy_request_fulfilments.index')->with('success', 'Fulfilment created successfully.');
    }

    public function edit(PrivacyRequestFulfilments $record): View
    {
        $this->authorizeOwner($record);
        return view('privacy-request-fulfilments.form', compact('record'));
    }

    public function update(Request $request, PrivacyRequestFulfilments $record): RedirectResponse
    {
        $this->authorizeOwner($record);
        $record->update($this->validated($request));

        return redirect()->route('privacy_request_fulfilments.index')->with('success', 'Fulfilment updated successfully.');
    }

    public function destroy(PrivacyRequestFulfilments $record): RedirectResponse
    {
        $this->authorizeOwner($record);
        $record->delete();

        return redirect()->route('privacy_request_fulfilments.index')->with('success', 'Fulfilment deleted successfully.');
    }

    private function authorizeOwner(PrivacyRequestFulfilments $record): void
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
