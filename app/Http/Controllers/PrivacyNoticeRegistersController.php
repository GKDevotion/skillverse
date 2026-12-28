<?php

namespace App\Http\Controllers;

use App\Models\PrivacyNoticeRegisters;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

class PrivacyNoticeRegistersController extends Controller
{
    public function index(): View
    {
        $records = PrivacyNoticeRegisters::query()
            ->where('user_id', auth()->id())
            ->latest()
            ->paginate(15);

        return view('privacy-notice-registers.index', compact('records'));
    }

    public function create(): View
    {
        return view('privacy-notice-registers.form', ['record' => new PrivacyNoticeRegisters()]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request);
        $data['user_id'] = $request->user()->id;
        PrivacyNoticeRegisters::create($data);

        return redirect()->route('privacy_notice_registers.index')->with('success', 'Privacy notice created successfully.');
    }

    public function edit(PrivacyNoticeRegisters $record): View
    {
        $this->authorizeOwner($record);

        return view('privacy-notice-registers.form', compact('record'));
    }

    public function update(Request $request, PrivacyNoticeRegisters $record): RedirectResponse
    {
        $this->authorizeOwner($record);
        $record->update($this->validated($request));

        return redirect()->route('privacy_notice_registers.index')->with('success', 'Privacy notice updated successfully.');
    }

    public function destroy(PrivacyNoticeRegisters $record): RedirectResponse
    {
        $this->authorizeOwner($record);
        $record->delete();

        return redirect()->route('privacy_notice_registers.index')->with('success', 'Privacy notice deleted successfully.');
    }

    private function authorizeOwner(PrivacyNoticeRegisters $record): void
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
