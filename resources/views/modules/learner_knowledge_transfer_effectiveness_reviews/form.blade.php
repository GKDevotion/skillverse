@extends('layouts.app')

@section('content')
<div class="container py-4">
    <div class="mb-3">
        <h1 class="h3 mb-1">{{ $record->exists ? 'Edit' : 'Add' }} Learner Knowledge Transfer Effectiveness Reviews</h1>
        <p class="text-muted mb-0">Enter the details below.</p>
    </div>
    <form method="POST" action="{{ $record->exists ? route('sv.p651.update', $record) : route('sv.p651.store') }}" class="card border-0 shadow-sm">
        @csrf
        @if ($record->exists) @method('PUT') @endif
        <div class="card-body">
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
                        @foreach (['pending' => 'Pending', 'in_review' => 'In review', 'completed' => 'Completed', 'on_hold' => 'On hold'] as $value => $label)
                            <option value="{{ $value }}" @selected(old('status', $record->status ?: 'pending') === $value)>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label" for="reviewed_on">Reviewed on</label>
                    <input type="date" id="reviewed_on" name="reviewed_on" class="form-control" value="{{ old('reviewed_on', optional($record->reviewed_on)->format('Y-m-d')) }}">
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label" for="due_on">Due on</label>
                    <input type="date" id="due_on" name="due_on" class="form-control" value="{{ old('due_on', optional($record->due_on)->format('Y-m-d')) }}">
                </div>
            </div>
            <div class="mb-3">
                <label class="form-label" for="notes">Notes</label>
                <textarea id="notes" name="notes" rows="4" maxlength="5000" class="form-control">{{ old('notes', $record->notes) }}</textarea>
            </div>
        </div>
        <div class="card-footer bg-white d-flex gap-2">
            <button class="btn btn-primary" type="submit">Save</button>
            <a class="btn btn-outline-secondary" href="{{ route('sv.p651.index') }}">Cancel</a>
        </div>
    </form>
</div>
@endsection
