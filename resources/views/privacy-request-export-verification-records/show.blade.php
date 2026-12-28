@extends('layouts.app')

@section('content')
<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1 class="h3 mb-0">Privacy Request Export Verification Records</h1>
        <div class="d-flex gap-2">
            <a class="btn btn-outline-primary" href="{{ route('privacy.request.export.verification.records.edit', $record) }}">Edit</a>
            <a class="btn btn-outline-secondary" href="{{ route('privacy.request.export.verification.records.index') }}">Back</a>
        </div>
    </div>
    @if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
    <div class="card border-0 shadow-sm"><div class="card-body">
        <h2 class="h5">{{ $record->title }}</h2>
        <dl class="row mb-0">
            <dt class="col-sm-3">Reference</dt><dd class="col-sm-9">{{ $record->reference_code ?: '—' }}</dd>
            <dt class="col-sm-3">Status</dt><dd class="col-sm-9">{{ str_replace('_', ' ', $record->status) }}</dd>
            <dt class="col-sm-3">Due date</dt><dd class="col-sm-9">{{ optional($record->due_date)->format('d M Y') ?: '—' }}</dd>
            <dt class="col-sm-3">Notes</dt><dd class="col-sm-9">{{ $record->notes ?: '—' }}</dd>
        </dl>
        <form method="POST" action="{{ route('privacy.request.export.verification.records.destroy', $record) }}" class="mt-4" onsubmit="return confirm('Delete this record?')">
            @csrf @method('DELETE')
            <button class="btn btn-outline-danger btn-sm" type="submit">Delete record</button>
        </form>
    </div></div>
</div>
@endsection
