@extends('layouts.app')

@section('content')
<div class="container py-4">
    <h1 class="h3 mb-3">{{ $record->exists ? 'Edit' : 'Create' }} Privacy Request Export Verification Records</h1>
    <form method="POST" action="{{ $record->exists ? route('privacy.request.export.verification.records.update', $record) : route('privacy.request.export.verification.records.store') }}" class="card border-0 shadow-sm p-4">
        @csrf
        @if($record->exists) @method('PUT') @endif
        <div class="mb-3">
            <label class="form-label" for="title">Title</label>
            <input id="title" name="title" class="form-control @error('title') is-invalid @enderror" maxlength="180" required value="{{ old('title', $record->title) }}">
            @error('title')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <div class="row">
            <div class="col-md-6 mb-3">
                <label class="form-label" for="reference_code">Reference code</label>
                <input id="reference_code" name="reference_code" class="form-control" maxlength="80" value="{{ old('reference_code', $record->reference_code) }}">
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label" for="status">Status</label>
                <select id="status" name="status" class="form-select" required>
                    @foreach(['draft' => 'Draft', 'in_progress' => 'In progress', 'completed' => 'Completed', 'on_hold' => 'On hold'] as $value => $label)
                        <option value="{{ $value }}" @selected(old('status', $record->status ?: 'draft') === $value)>{{ $label }}</option>
                    @endforeach
                </select>
            </div>
        </div>
        <div class="mb-3">
            <label class="form-label" for="due_date">Due date</label>
            <input type="date" id="due_date" name="due_date" class="form-control" value="{{ old('due_date', optional($record->due_date)->format('Y-m-d')) }}">
        </div>
        <div class="mb-3">
            <label class="form-label" for="notes">Notes</label>
            <textarea id="notes" name="notes" rows="4" maxlength="5000" class="form-control">{{ old('notes', $record->notes) }}</textarea>
        </div>
        <div class="d-flex gap-2">
            <button class="btn btn-primary" type="submit">Save record</button>
            <a class="btn btn-outline-secondary" href="{{ route('privacy.request.export.verification.records.index') }}">Cancel</a>
        </div>
    </form>
</div>
@endsection
