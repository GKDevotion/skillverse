<?php

namespace App\Http\Controllers;

use App\Models\PrivacyCrossBorderTransfers;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

class PrivacyCrossBorderTransfersController extends Controller
{
    public function index(): View
    {
        $records = PrivacyCrossBorderTransfers::query()
            ->where('user_id', auth()->id())
            ->latest()
            ->paginate(15);

        return view('privacy-cross-border-transfers.index', compact('records'));
    }

    public function create(): View
    {
        return view('privacy-cross-border-transfers.form', ['record' => new PrivacyCrossBorderTransfers()]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request);
        $data['user_id'] = $request->user()->id;
        PrivacyCrossBorderTransfers::create($data);

        return redirect()->route('privacy_cross_border_transfers.index')->with('success', 'Transfer created successfully.');
    }

    public function edit(PrivacyCrossBorderTransfers $record): View
    {
        $this->authorizeOwner($record);

        return view('privacy-cross-border-transfers.form', compact('record'));
    }

    public function update(Request $request, PrivacyCrossBorderTransfers $record): RedirectResponse
    {
        $this->authorizeOwner($record);
        $record->update($this->validated($request));

        return redirect()->route('privacy_cross_border_transfers.index')->with('success', 'Transfer updated successfully.');
    }

    public function destroy(PrivacyCrossBorderTransfers $record): RedirectResponse
    {
        $this->authorizeOwner($record);
        $record->delete();

        return redirect()->route('privacy_cross_border_transfers.index')->with('success', 'Transfer deleted successfully.');
    }

    private function authorizeOwner(PrivacyCrossBorderTransfers $record): void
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
