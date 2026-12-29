@extends('layouts.app')

@section('content')
<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1 class="h3 mb-0">Learning Resource Effectiveness Assessments</h1>
        <a class="btn btn-outline-primary" href="{{ route('sv.p608.edit', $record) }}">Edit record</a>
    </div>
    <div class="card border-0 shadow-sm"><div class="card-body">
        <h2 class="h5">{{ $record->title }}</h2>
        <dl class="row mb-0">
            <dt class="col-sm-3">Reference</dt><dd class="col-sm-9">{{ $record->reference ?: '—' }}</dd>
            <dt class="col-sm-3">Status</dt><dd class="col-sm-9">{{ str_replace('_', ' ', ucfirst($record->status)) }}</dd>
            <dt class="col-sm-3">Due date</dt><dd class="col-sm-9">{{ optional($record->due_date)->format('d M Y') ?: '—' }}</dd>
            <dt class="col-sm-3">Notes</dt><dd class="col-sm-9">{{ $record->notes ?: '—' }}</dd>
        </dl>
    </div></div>
    <a class="btn btn-link mt-3 px-0" href="{{ route('sv.p608.index') }}">Back to list</a>
</div>
@endsection
