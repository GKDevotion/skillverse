<?php
namespace App\Http\Controllers;

use App\Models\PrivacyRequestDataSourceRegister;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class PrivacyRequestDataSourceRegisterController extends Controller
{
    public function index()
    {
        $records = PrivacyRequestDataSourceRegister::where('user_id', auth()->id())->latest()->paginate(15);
        return view('privacy-request-data-source-registers.index', compact('records'));
    }

    public function create()
    {
        return view('privacy-request-data-source-registers.form', ['record' => new PrivacyRequestDataSourceRegister()]);
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);
        $data['user_id'] = auth()->id();
        $record = PrivacyRequestDataSourceRegister::create($data);
        return redirect()->route('privacy.request.data.source.registers.show', $record)->with('success', 'Record created successfully.');
    }

    public function show(PrivacyRequestDataSourceRegister $record)
    {
        $this->authorizeOwner($record);
        return view('privacy-request-data-source-registers.show', compact('record'));
    }

    public function edit(PrivacyRequestDataSourceRegister $record)
    {
        $this->authorizeOwner($record);
        return view('privacy-request-data-source-registers.form', compact('record'));
    }

    public function update(Request $request, PrivacyRequestDataSourceRegister $record)
    {
        $this->authorizeOwner($record);
        $record->update($this->validated($request));
        return redirect()->route('privacy.request.data.source.registers.show', $record)->with('success', 'Record updated successfully.');
    }

    public function destroy(PrivacyRequestDataSourceRegister $record)
    {
        $this->authorizeOwner($record);
        $record->delete();
        return redirect()->route('privacy.request.data.source.registers.index')->with('success', 'Record deleted successfully.');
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

    private function authorizeOwner(PrivacyRequestDataSourceRegister $record): void
    {
        abort_unless((int) $record->user_id === (int) auth()->id(), 404);
    }
}
