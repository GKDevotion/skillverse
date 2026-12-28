<?php

namespace App\Http\Controllers;

use App\Models\PrivacyRequestInformationRetrievalLog;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class PrivacyRequestInformationRetrievalLogController extends Controller
{
    public function index()
    {
        $records = PrivacyRequestInformationRetrievalLog::where('user_id', auth()->id())->latest()->paginate(15);
        return view('privacy-request-information-retrieval-logs.index', compact('records'));
    }

    public function create()
    {
        return view('privacy-request-information-retrieval-logs.form', ['record' => new PrivacyRequestInformationRetrievalLog()]);
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);
        $data['user_id'] = auth()->id();
        $record = PrivacyRequestInformationRetrievalLog::create($data);

        return redirect()->route('privacy.request.information.retrieval.logs.show', $record)
            ->with('success', 'Record created successfully.');
    }

    public function show(PrivacyRequestInformationRetrievalLog $record)
    {
        $this->authorizeOwner($record);
        return view('privacy-request-information-retrieval-logs.show', compact('record'));
    }

    public function edit(PrivacyRequestInformationRetrievalLog $record)
    {
        $this->authorizeOwner($record);
        return view('privacy-request-information-retrieval-logs.form', compact('record'));
    }

    public function update(Request $request, PrivacyRequestInformationRetrievalLog $record)
    {
        $this->authorizeOwner($record);
        $record->update($this->validated($request));

        return redirect()->route('privacy.request.information.retrieval.logs.show', $record)
            ->with('success', 'Record updated successfully.');
    }

    public function destroy(PrivacyRequestInformationRetrievalLog $record)
    {
        $this->authorizeOwner($record);
        $record->delete();

        return redirect()->route('privacy.request.information.retrieval.logs.index')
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

    private function authorizeOwner(PrivacyRequestInformationRetrievalLog $record): void
    {
        abort_unless((int) $record->user_id === (int) auth()->id(), 404);
    }
}
