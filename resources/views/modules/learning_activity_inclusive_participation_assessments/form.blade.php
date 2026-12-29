@extends('layouts.app')

@section('content')
<div class="container py-4">
    <h1 class="h4 mb-3">{{ $record->exists ? 'Edit' : 'Create' }} – Learning Activity Inclusive Participation Assessments</h1>
    <form method="POST" action="{{ $record->exists ? route('sv.p692.update', $record) : route('sv.p692.store') }}" class="card card-body">
        @csrf
        @if($record->exists) @method('PUT') @endif
        <div class="mb-3">
            <label for="title" class="form-label">Title</label>
            <input id="title" name="title" class="form-control" maxlength="180" required value="{{ old('title', $record->title) }}">
            @error('title')<div class="text-danger">{{ $message }}</div>@enderror
        </div>
        <div class="mb-3">
            <label for="reference_code" class="form-label">Reference code</label>
            <input id="reference_code" name="reference_code" class="form-control" maxlength="80" value="{{ old('reference_code', $record->reference_code) }}">
        </div>
        <div class="mb-3">
            <label for="status" class="form-label">Status</label>
            <select id="status" name="status" class="form-select" required>
                @foreach(['pending','in_progress','completed','on_hold'] as $status)
                    <option value="{{ $status }}" @selected(old('status', $record->status ?: 'pending') === $status)>{{ ucfirst(str_replace('_', ' ', $status)) }}</option>
                @endforeach
            </select>
        </div>
        <div class="mb-3">
            <label for="review_date" class="form-label">Review date</label>
            <input id="review_date" type="date" name="review_date" class="form-control" value="{{ old('review_date', optional($record->review_date)->format('Y-m-d')) }}">
        </div>
        <div class="mb-3">
            <label for="notes" class="form-label">Notes</label>
            <textarea id="notes" name="notes" class="form-control" rows="4" maxlength="5000">{{ old('notes', $record->notes) }}</textarea>
        </div>
        <div>
            <button class="btn btn-primary" type="submit">Save</button>
            <a href="{{ route('sv.p692.index') }}" class="btn btn-outline-secondary">Cancel</a>
        </div>
    </form>
</div>
@endsection
