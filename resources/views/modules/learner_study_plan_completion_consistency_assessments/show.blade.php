@extends('layouts.app')
@section('content')
<div class="container py-4">
    <div class="d-flex justify-content-between mb-3"><h3>Learner Study Plan Completion Consistency Assessments</h3><a class="btn btn-outline-secondary" href="{{ route('sv.p734.index') }}">Back</a></div>
    <div class="card"><div class="card-body"><h5>{{ $record->title }}</h5>
    <p><strong>Reference:</strong> {{ $record->reference_code ?: '—' }}</p>
    <p><strong>Status:</strong> {{ str_replace('_', ' ', $record->status) }}</p>
    <p><strong>Review date:</strong> {{ $record->review_date?->format('d M Y') ?: '—' }}</p>
    <p><strong>Notes:</strong><br>{{ $record->notes ?: '—' }}</p>
    <a class="btn btn-primary" href="{{ route('sv.p734.edit', $record) }}">Edit</a></div></div>
</div>
@endsection
