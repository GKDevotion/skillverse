<?php

namespace App\Http\Controllers;

use App\Models\PrivacyProcessorInstructions;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

class PrivacyProcessorInstructionsController extends Controller
{
    public function index(): View
    {
        $records = PrivacyProcessorInstructions::where('user_id', auth()->id())->latest()->paginate(15);
        return view('privacy-processor-instructions.index', compact('records'));
    }

    public function create(): View
    {
        return view('privacy-processor-instructions.form', ['record' => new PrivacyProcessorInstructions()]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request);
        $data['user_id'] = $request->user()->id;
        PrivacyProcessorInstructions::create($data);
        return redirect()->route('privacy_processor_instructions.index')->with('success', 'Processor instruction created successfully.');
    }

    public function edit(PrivacyProcessorInstructions $record): View
    {
        $this->authorizeOwner($record);
        return view('privacy-processor-instructions.form', compact('record'));
    }

    public function update(Request $request, PrivacyProcessorInstructions $record): RedirectResponse
    {
        $this->authorizeOwner($record);
        $record->update($this->validated($request));
        return redirect()->route('privacy_processor_instructions.index')->with('success', 'Processor instruction updated successfully.');
    }

    public function destroy(PrivacyProcessorInstructions $record): RedirectResponse
    {
        $this->authorizeOwner($record);
        $record->delete();
        return redirect()->route('privacy_processor_instructions.index')->with('success', 'Processor instruction deleted successfully.');
    }

    private function authorizeOwner(PrivacyProcessorInstructions $record): void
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
