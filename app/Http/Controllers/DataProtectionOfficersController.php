<?php

namespace App\Http\Controllers;

use App\Models\DataProtectionOfficers;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

class DataProtectionOfficersController extends Controller
{
    public function index(): View
    {
        $records = DataProtectionOfficers::query()
            ->where('user_id', auth()->id())
            ->latest()
            ->paginate(15);

        return view('data-protection-officers.index', compact('records'));
    }

    public function create(): View
    {
        return view('data-protection-officers.form', ['record' => new DataProtectionOfficers()]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request);
        $data['user_id'] = $request->user()->id;
        DataProtectionOfficers::create($data);

        return redirect()->route('data_protection_officers.index')->with('success', 'Officer created successfully.');
    }

    public function edit(DataProtectionOfficers $record): View
    {
        $this->authorizeOwner($record);

        return view('data-protection-officers.form', compact('record'));
    }

    public function update(Request $request, DataProtectionOfficers $record): RedirectResponse
    {
        $this->authorizeOwner($record);
        $record->update($this->validated($request));

        return redirect()->route('data_protection_officers.index')->with('success', 'Officer updated successfully.');
    }

    public function destroy(DataProtectionOfficers $record): RedirectResponse
    {
        $this->authorizeOwner($record);
        $record->delete();

        return redirect()->route('data_protection_officers.index')->with('success', 'Officer deleted successfully.');
    }

    private function authorizeOwner(DataProtectionOfficers $record): void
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
