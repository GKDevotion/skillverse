<?php

namespace App\Http\Controllers;

use App\Models\PrivacyRequestPostDeliveryFollowup;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class PrivacyRequestPostDeliveryFollowupController extends Controller
{
    public function index()
    {
        $records = PrivacyRequestPostDeliveryFollowup::where('user_id', auth()->id())->latest()->paginate(15);
        return view('privacy-request-post-delivery-followups.index', compact('records'));
    }

    public function create()
    {
        return view('privacy-request-post-delivery-followups.form', ['record' => new PrivacyRequestPostDeliveryFollowup()]);
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);
        $data['user_id'] = auth()->id();
        $record = PrivacyRequestPostDeliveryFollowup::create($data);

        return redirect()->route('privacy.request.post.delivery.followups.show', $record)
            ->with('success', 'Record created successfully.');
    }

    public function show(PrivacyRequestPostDeliveryFollowup $record)
    {
        $this->authorizeOwner($record);
        return view('privacy-request-post-delivery-followups.show', compact('record'));
    }

    public function edit(PrivacyRequestPostDeliveryFollowup $record)
    {
        $this->authorizeOwner($record);
        return view('privacy-request-post-delivery-followups.form', compact('record'));
    }

    public function update(Request $request, PrivacyRequestPostDeliveryFollowup $record)
    {
        $this->authorizeOwner($record);
        $record->update($this->validated($request));

        return redirect()->route('privacy.request.post.delivery.followups.show', $record)
            ->with('success', 'Record updated successfully.');
    }

    public function destroy(PrivacyRequestPostDeliveryFollowup $record)
    {
        $this->authorizeOwner($record);
        $record->delete();

        return redirect()->route('privacy.request.post.delivery.followups.index')
            ->with('success', 'Record deleted successfully.');
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'title' => ['required', 'string', 'max:180'],
            'reference_code' => ['nullable', 'string', 'max:80'],
            'status' => ['required', Rule::in(['draft', 'in_progress', 'completed', 'on_hold'])],
            'due_date' => ['nullable', 'date'],
            'notes' => ['nullable', 'string', 'max:5000'],
        ]);
    }

    private function authorizeOwner(PrivacyRequestPostDeliveryFollowup $record): void
    {
        abort_unless((int) $record->user_id === (int) auth()->id(), 404);
    }
}
