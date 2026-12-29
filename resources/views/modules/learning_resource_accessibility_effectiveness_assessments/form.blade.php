@extends('layouts.app')

@section('content')
<div class="container py-4">
    <h1 class="h4 mb-3">{{ $record->exists ? 'Edit' : 'Create' }} – Learning Resource Accessibility Effectiveness Assessments</h1>
    <form method="POST" action="{{ $record->exists ? route('sv.p678.update', $record) : route('sv.p678.store') }}" class="card card-body">
        @csrf
        @if($record->exists) @method('PUT') @endif
        <div class="mb-3">
            <label class="form-label" for="title">Title</label>
            <input id="title" name="title" class="form-control" maxlength="180" required value="{{ old('title', $record->title) }}">
            @error('title')<div class="text-danger">{{ $message }}</div>@enderror
        </div>
        <div class="mb-3">
            <label class="form-label" for="reference_code">Reference code</label>
            <input id="reference_code" name="reference_code" class="form-control" maxlength="80" value="{{ old('reference_code', $record->reference_code) }}">
        </div>
        <div class="mb-3">
            <label class="form-label" for="status">Status</label>
            <select id="status" name="status" class="form-select" required>
                @foreach(['pending','in_progress','completed','on_hold'] as $status)
                    <option value="{{ $status }}" @selected(old('status', $record->status ?: 'pending') === $status)>{{ ucfirst(str_replace('_', ' ', $status)) }}</option>
                @endforeach
            </select>
        </div>
        <div class="mb-3">
            <label class="form-label" for="review_date">Review date</label>
            <input id="review_date" type="date" name="review_date" class="form-control" value="{{ old('review_date', optional($record->review_date)->format('Y-m-d')) }}">
        </div>
        <div class="mb-3">
            <label class="form-label" for="notes">Notes</label>
            <textarea id="notes" name="notes" class="form-control" rows="4" maxlength="5000">{{ old('notes', $record->notes) }}</textarea>
        </div>
        <div>
            <button class="btn btn-primary" type="submit">Save</button>
            <a href="{{ route('sv.p678.index') }}" class="btn btn-outline-secondary">Cancel</a>
        </div>
    </form>
</div>
@endsection
