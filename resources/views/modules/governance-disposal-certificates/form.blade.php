@extends('layouts.app')

@section('content')
<div class="container py-4">
    <h3 class="mb-3">{{ $record->exists ? 'Edit' : 'Create' }} Disposal certificate</h3>
    <form method="POST" action="{{ $record->exists ? route('governance-disposal-certificates.update', $record) : route('governance-disposal-certificates.store') }}" class="card card-body">
        @csrf
        @if($record->exists) @method('PUT') @endif
        <div class="mb-3">
            <label class="form-label">Title *</label>
            <input name="title" class="form-control" maxlength="180" required value="{{ old('title', $record->title) }}">
            @error('title')<div class="text-danger">{{ $message }}</div>@enderror
        </div>
        <div class="row">
            <div class="col-md-6 mb-3">
                <label class="form-label">Reference code</label>
                <input name="reference_code" class="form-control" value="{{ old('reference_code', $record->reference_code) }}">
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label">Status</label>
                <select name="status" class="form-select">
                    @foreach(['draft'=>'Draft','in_review'=>'In review','approved'=>'Approved','rejected'=>'Rejected','closed'=>'Closed'] as $valueKey=>$value)
                        <option value="{{ $valueKey }}" @selected(old('status', $record->status ?: 'draft') === $valueKey)>{{ $value }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label">Owner</label>
                <input name="owner_name" class="form-control" value="{{ old('owner_name', $record->owner_name) }}">
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label">Due date</label>
                <input type="date" name="due_date" class="form-control" value="{{ old('due_date', optional($record->due_date)->format('Y-m-d')) }}">
            </div>
        </div>
        <div class="mb-3">
            <label class="form-label">Description</label>
            <textarea name="description" rows="3" class="form-control">{{ old('description', $record->description) }}</textarea>
        </div>
        <div class="mb-3">
            <label class="form-label">Resolution / notes</label>
            <textarea name="resolution" rows="3" class="form-control">{{ old('resolution', $record->resolution) }}</textarea>
        </div>
        <div class="d-flex gap-2">
            <button class="btn btn-primary">Save</button>
            <a class="btn btn-light" href="{{ route('governance-disposal-certificates.index') }}">Cancel</a>
        </div>
    </form>
</div>
@endsection
