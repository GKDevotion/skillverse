@extends('layouts.app')

@section('content')
<div class="container py-4">
    <h1 class="h3 mb-3">{{ $record->exists ? 'Edit' : 'Create' }} Learning Resource Effectiveness Assessments</h1>
    <form method="POST" action="{{ $record->exists ? route('sv.p608.update', $record) : route('sv.p608.store') }}" class="card card-body shadow-sm border-0">
        @csrf
        @if($record->exists) @method('PUT') @endif
        <div class="mb-3">
            <label class="form-label" for="title">Title</label>
            <input id="title" name="title" class="form-control @error('title') is-invalid @enderror" value="{{ old('title', $record->title) }}" required maxlength="180">
            @error('title')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <div class="row">
            <div class="col-md-6 mb-3">
                <label class="form-label" for="reference">Reference</label>
                <input id="reference" name="reference" class="form-control" value="{{ old('reference', $record->reference) }}" maxlength="100">
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label" for="status">Status</label>
                <select id="status" name="status" class="form-select" required>
                    @foreach(['pending' => 'Pending', 'in_progress' => 'In progress', 'completed' => 'Completed', 'on_hold' => 'On hold'] as $value => $label)
                        <option value="{{ $value }}" @selected(old('status', $record->status ?: 'pending') === $value)>{{ $label }}</option>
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
            <textarea id="notes" name="notes" rows="4" class="form-control" maxlength="10000">{{ old('notes', $record->notes) }}</textarea>
        </div>
        <div class="d-flex gap-2">
            <button class="btn btn-primary" type="submit">Save record</button>
            <a class="btn btn-outline-secondary" href="{{ route('sv.p608.index') }}">Cancel</a>
        </div>
    </form>
</div>
@endsection
