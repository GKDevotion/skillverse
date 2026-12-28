<?php
namespace App\Http\Controllers;

use App\Models\PrivacyRequestQualityAssuranceSample;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class PrivacyRequestQualityAssuranceSampleController extends Controller
{
    public function index()
    {
        $records = PrivacyRequestQualityAssuranceSample::where('user_id', auth()->id())->latest()->paginate(15);
        return view('privacy-request-quality-assurance-samples.index', compact('records'));
    }

    public function create()
    {
        return view('privacy-request-quality-assurance-samples.form', ['record' => new PrivacyRequestQualityAssuranceSample()]);
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);
        $data['user_id'] = auth()->id();
        $record = PrivacyRequestQualityAssuranceSample::create($data);
        return redirect()->route('privacy.request.quality.assurance.samples.show', $record)->with('success', 'Record created successfully.');
    }

    public function show(PrivacyRequestQualityAssuranceSample $record)
    {
        $this->authorizeOwner($record);
        return view('privacy-request-quality-assurance-samples.show', compact('record'));
    }

    public function edit(PrivacyRequestQualityAssuranceSample $record)
    {
        $this->authorizeOwner($record);
        return view('privacy-request-quality-assurance-samples.form', compact('record'));
    }

    public function update(Request $request, PrivacyRequestQualityAssuranceSample $record)
    {
        $this->authorizeOwner($record);
        $record->update($this->validated($request));
        return redirect()->route('privacy.request.quality.assurance.samples.show', $record)->with('success', 'Record updated successfully.');
    }

    public function destroy(PrivacyRequestQualityAssuranceSample $record)
    {
        $this->authorizeOwner($record);
        $record->delete();
        return redirect()->route('privacy.request.quality.assurance.samples.index')->with('success', 'Record deleted successfully.');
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

    private function authorizeOwner(PrivacyRequestQualityAssuranceSample $record): void
    {
        abort_unless((int) $record->user_id === (int) auth()->id(), 404);
    }
}
