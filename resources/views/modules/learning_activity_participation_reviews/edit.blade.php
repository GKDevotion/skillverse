@extends('layouts.app')

@section('content')
<div class="container py-4">
    <h1 class="h3 mb-3">Learning Activity Participation Reviews — { '{' }{ isset($record) ? 'Edit' : 'Create' }{ '}' }</h1>
    <div class="card border-0 shadow-sm"><div class="card-body">
        <form method="POST" action="{{ isset($record) ? route('sv.p541.update', $record) : route('sv.p541.store') }}">
            @csrf
            @if(isset($record)) @method('PUT') @endif
            <div class="mb-3">
    <label class="form-label" for="title">Title <span class="text-danger">*</span></label>
    <input id="title" name="title" class="form-control @error('title') is-invalid @enderror" maxlength="180" required value="{{ old('title', $record->title ?? '') }}">
    @error('title')<div class="invalid-feedback">{{ $message }}</div>@enderror
</div>
<div class="row">
    <div class="col-md-6 mb-3">
        <label class="form-label" for="reference">Reference</label>
        <input id="reference" name="reference" class="form-control" maxlength="100" value="{{ old('reference', $record->reference ?? '') }}">
    </div>
    <div class="col-md-6 mb-3">
        <label class="form-label" for="status">Status</label>
        <select id="status" name="status" class="form-select" required>
            @foreach(['draft' => 'Draft', 'in_progress' => 'In progress', 'completed' => 'Completed', 'on_hold' => 'On hold'] as $value => $label)
                <option value="{{ $value }}" @selected(old('status', $record->status ?? 'draft') === $value)>{{ $label }}</option>
            @endforeach
        </select>
    </div>
    <div class="col-md-6 mb-3">
        <label class="form-label" for="due_date">Due date</label>
        <input type="date" id="due_date" name="due_date" class="form-control" value="{{ old('due_date', isset($record) && $record->due_date ? $record->due_date->format('Y-m-d') : '') }}">
    </div>
</div>
<div class="mb-3">
    <label class="form-label" for="notes">Notes</label>
    <textarea id="notes" name="notes" rows="4" maxlength="5000" class="form-control">{{ old('notes', $record->notes ?? '') }}</textarea>
</div>

            <button class="btn btn-primary" type="submit">Save record</button>
            <a class="btn btn-light" href="{{ route('sv.p541.index') }}">Cancel</a>
        </form>
    </div></div>
</div>
@endsection
