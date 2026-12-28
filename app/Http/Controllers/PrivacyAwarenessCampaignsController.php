<?php

namespace App\Http\Controllers;

use App\Models\PrivacyAwarenessCampaigns;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

class PrivacyAwarenessCampaignsController extends Controller
{
    public function index(): View
    {
        $records = PrivacyAwarenessCampaigns::where('user_id', auth()->id())->latest()->paginate(15);
        return view('privacy-awareness-campaigns.index', compact('records'));
    }

    public function create(): View
    {
        return view('privacy-awareness-campaigns.form', ['record' => new PrivacyAwarenessCampaigns()]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request);
        $data['user_id'] = $request->user()->id;
        PrivacyAwarenessCampaigns::create($data);
        return redirect()->route('privacy_awareness_campaigns.index')->with('success', 'Awareness campaign created successfully.');
    }

    public function edit(PrivacyAwarenessCampaigns $record): View
    {
        $this->authorizeOwner($record);
        return view('privacy-awareness-campaigns.form', compact('record'));
    }

    public function update(Request $request, PrivacyAwarenessCampaigns $record): RedirectResponse
    {
        $this->authorizeOwner($record);
        $record->update($this->validated($request));
        return redirect()->route('privacy_awareness_campaigns.index')->with('success', 'Awareness campaign updated successfully.');
    }

    public function destroy(PrivacyAwarenessCampaigns $record): RedirectResponse
    {
        $this->authorizeOwner($record);
        $record->delete();
        return redirect()->route('privacy_awareness_campaigns.index')->with('success', 'Awareness campaign deleted successfully.');
    }

    private function authorizeOwner(PrivacyAwarenessCampaigns $record): void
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
