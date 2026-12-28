<?php

namespace App\Http\Controllers;

use App\Models\PrivacyNoticeDeliveryLogs;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

class PrivacyNoticeDeliveryLogsController extends Controller
{
    public function index(): View
    {
        $records = PrivacyNoticeDeliveryLogs::where('user_id', auth()->id())->latest()->paginate(15);
        return view('privacy-notice-delivery-logs.index', compact('records'));
    }

    public function create(): View
    {
        return view('privacy-notice-delivery-logs.form', ['record' => new PrivacyNoticeDeliveryLogs()]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request);
        $data['user_id'] = $request->user()->id;
        PrivacyNoticeDeliveryLogs::create($data);
        return redirect()->route('privacy_notice_delivery_logs.index')->with('success', 'Delivery log created successfully.');
    }

    public function edit(PrivacyNoticeDeliveryLogs $record): View
    {
        $this->authorizeOwner($record);
        return view('privacy-notice-delivery-logs.form', compact('record'));
    }

    public function update(Request $request, PrivacyNoticeDeliveryLogs $record): RedirectResponse
    {
        $this->authorizeOwner($record);
        $record->update($this->validated($request));
        return redirect()->route('privacy_notice_delivery_logs.index')->with('success', 'Delivery log updated successfully.');
    }

    public function destroy(PrivacyNoticeDeliveryLogs $record): RedirectResponse
    {
        $this->authorizeOwner($record);
        $record->delete();
        return redirect()->route('privacy_notice_delivery_logs.index')->with('success', 'Delivery log deleted successfully.');
    }

    private function authorizeOwner(PrivacyNoticeDeliveryLogs $record): void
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
