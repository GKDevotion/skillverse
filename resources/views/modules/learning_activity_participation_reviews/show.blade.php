@extends('layouts.app')

@section('content')
<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1 class="h3 mb-0">Learning Activity Participation Reviews</h1>
        <div><a class="btn btn-outline-secondary" href="{{ route('sv.p541.edit', $record) }}">Edit</a>
        <a class="btn btn-light" href="{{ route('sv.p541.index') }}">Back</a></div>
    </div>
    <div class="card border-0 shadow-sm"><div class="card-body">
        <h2 class="h5">{{ $record->title }}</h2>
        <dl class="row mb-0">
            <dt class="col-sm-3">Reference</dt><dd class="col-sm-9">{{ $record->reference ?: '—' }}</dd>
            <dt class="col-sm-3">Status</dt><dd class="col-sm-9">{{ str_replace('_', ' ', $record->status) }}</dd>
            <dt class="col-sm-3">Due date</dt><dd class="col-sm-9">{{ optional($record->due_date)->format('d M Y') ?: '—' }}</dd>
            <dt class="col-sm-3">Notes</dt><dd class="col-sm-9">{{ $record->notes ?: '—' }}</dd>
        </dl>
    </div></div>
</div>
@endsection
