<?php

namespace App\Http\Controllers;

use App\Models\PrivacyRequestOperationalHandoff;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class PrivacyRequestOperationalHandoffController extends Controller
{
    public function index()
    {
        $records = PrivacyRequestOperationalHandoff::where('user_id', auth()->id())
            ->latest()->paginate(15);

        return view('privacy-request-operational-handoffs.index', compact('records'));
    }

    public function create()
    {
        return view('privacy-request-operational-handoffs.form', ['record' => new PrivacyRequestOperationalHandoff()]);
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);
        $data['user_id'] = auth()->id();
        $record = PrivacyRequestOperationalHandoff::create($data);

        return redirect()->route('privacy.request.operational.handoffs.show', $record)
            ->with('success', 'Record created successfully.');
    }

    public function show(PrivacyRequestOperationalHandoff $record)
    {
        $this->authorizeOwner($record);
        return view('privacy-request-operational-handoffs.show', compact('record'));
    }

    public function edit(PrivacyRequestOperationalHandoff $record)
    {
        $this->authorizeOwner($record);
        return view('privacy-request-operational-handoffs.form', compact('record'));
    }

    public function update(Request $request, PrivacyRequestOperationalHandoff $record)
    {
        $this->authorizeOwner($record);
        $record->update($this->validated($request, $record));

        return redirect()->route('privacy.request.operational.handoffs.show', $record)
            ->with('success', 'Record updated successfully.');
    }

    public function destroy(PrivacyRequestOperationalHandoff $record)
    {
        $this->authorizeOwner($record);
        $record->delete();

        return redirect()->route('privacy.request.operational.handoffs.index')
            ->with('success', 'Record deleted successfully.');
    }

    private function validated(Request $request, ?PrivacyRequestOperationalHandoff $record = null): array
    {
        return $request->validate([
            'title' => ['required', 'string', 'max:180'],
            'reference_code' => ['nullable', 'string', 'max:80'],
            'status' => ['required', Rule::in(['draft', 'in_progress', 'completed', 'on_hold'])],
            'due_date' => ['nullable', 'date'],
            'notes' => ['nullable', 'string', 'max:5000'],
        ]);
    }

    private function authorizeOwner(PrivacyRequestOperationalHandoff $record): void
    {
        abort_unless((int) $record->user_id === (int) auth()->id(), 404);
    }
}
