@extends('layouts.app')

@section('content')
<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1 class="h4 mb-0">Learning Resource Accessibility Effectiveness Assessments</h1>
        <a class="btn btn-outline-primary" href="{{ route('sv.p678.edit', $record) }}">Edit</a>
    </div>
    <div class="card card-body">
        <h2 class="h5">{{ $record->title }}</h2>
        <p><strong>Reference:</strong> {{ $record->reference_code ?: '—' }}</p>
        <p><strong>Status:</strong> {{ ucfirst(str_replace('_', ' ', $record->status)) }}</p>
        <p><strong>Review date:</strong> {{ optional($record->review_date)->format('d M Y') ?? '—' }}</p>
        <p><strong>Notes:</strong><br>{{ $record->notes ?: '—' }}</p>
        <a href="{{ route('sv.p678.index') }}">Back to list</a>
    </div>
</div>
@endsection
