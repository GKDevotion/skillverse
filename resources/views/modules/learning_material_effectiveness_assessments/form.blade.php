@extends('layouts.app')

@section('content')
<div class="container py-4">
    <h1 class="h3 mb-3">{{ $record->exists ? 'Edit' : 'Create' }} Learning Material Effectiveness Assessments</h1>
    <form method="POST" action="{{ $record->exists ? route('sv.p585.update', $record) : route('sv.p585.store') }}" class="card card-body">
        @csrf
        @if($record->exists) @method('PUT') @endif
        <div class="mb-3">
            <label class="form-label" for="title">Title</label>
            <input id="title" name="title" class="form-control" maxlength="180" required value="{{ old('title', $record->title) }}">
            @error('title')<div class="text-danger small">{{ $message }}</div>@enderror
        </div>
        <div class="row">
            <div class="col-md-6 mb-3">
                <label class="form-label" for="reference_code">Reference code</label>
                <input id="reference_code" name="reference_code" class="form-control" maxlength="80" value="{{ old('reference_code', $record->reference_code) }}">
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label" for="status">Status</label>
                <select id="status" name="status" class="form-select" required>
                    @foreach(['draft','in_review','approved','rejected','completed'] as $status)
                        <option value="{{ $status }}" @selected(old('status', $record->status ?: 'draft') === $status)>{{ ucfirst(str_replace('_', ' ', $status)) }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label" for="review_date">Review date</label>
                <input type="date" id="review_date" name="review_date" class="form-control" value="{{ old('review_date', optional($record->review_date)->format('Y-m-d')) }}">
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label" for="due_date">Due date</label>
                <input type="date" id="due_date" name="due_date" class="form-control" value="{{ old('due_date', optional($record->due_date)->format('Y-m-d')) }}">
            </div>
        </div>
        <div class="mb-3">
            <label class="form-label" for="notes">Notes</label>
            <textarea id="notes" name="notes" rows="4" class="form-control">{{ old('notes', $record->notes) }}</textarea>
        </div>
        <div class="d-flex gap-2">
            <button class="btn btn-primary">Save</button>
            <a href="{{ route('sv.p585.index') }}" class="btn btn-outline-secondary">Cancel</a>
        </div>
    </form>
</div>
@endsection
