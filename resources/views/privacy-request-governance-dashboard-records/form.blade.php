@extends('layouts.app')

@section('content')
<div class="container py-4">
    <div class="mb-3">
        <h1 class="h3 mb-1">{{ $record->exists ? 'Edit' : 'Add' }} Privacy Request Governance Dashboard Records</h1>
        <p class="text-muted mb-0">Enter the details below and save the record.</p>
    </div>
    <form method="POST" action="{{ $record->exists ? route('privacy_request_governance_dashboard_records.update', $record) : route('privacy_request_governance_dashboard_records.store') }}" class="card border-0 shadow-sm p-4">
        @csrf
        @if ($record->exists) @method('PUT') @endif
        <div class="mb-3">
            <label class="form-label" for="title">Title <span class="text-danger">*</span></label>
            <input class="form-control @error('title') is-invalid @enderror" id="title" name="title" maxlength="180" required value="{{ old('title', $record->title) }}">
            @error('title') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>
        <div class="row">
            <div class="col-md-6 mb-3">
                <label class="form-label" for="reference_code">Reference code</label>
                <input class="form-control @error('reference_code') is-invalid @enderror" id="reference_code" name="reference_code" maxlength="80" value="{{ old('reference_code', $record->reference_code) }}">
                @error('reference_code') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label" for="status">Status</label>
                <select class="form-select @error('status') is-invalid @enderror" id="status" name="status" required>
                    @foreach (['Open', 'In Progress', 'Completed', 'On Hold'] as $status)
                        <option value="{{ $status }}" @selected(old('status', $record->status ?: 'Open') === $status)>{{ $status }}</option>
                    @endforeach
                </select>
                @error('status') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
        </div>
        <div class="mb-3">
            <label class="form-label" for="due_date">Due date</label>
            <input type="date" class="form-control @error('due_date') is-invalid @enderror" id="due_date" name="due_date" value="{{ old('due_date', $record->due_date?->format('Y-m-d')) }}">
            @error('due_date') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>
        <div class="mb-3">
            <label class="form-label" for="notes">Notes</label>
            <textarea class="form-control @error('notes') is-invalid @enderror" id="notes" name="notes" rows="4" maxlength="5000">{{ old('notes', $record->notes) }}</textarea>
            @error('notes') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>
        <div class="d-flex gap-2">
            <button class="btn btn-primary" type="submit">Save record</button>
            <a class="btn btn-outline-secondary" href="{{ route('privacy_request_governance_dashboard_records.index') }}">Cancel</a>
        </div>
    </form>
</div>
@endsection
