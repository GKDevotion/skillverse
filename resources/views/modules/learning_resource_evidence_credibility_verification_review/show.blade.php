@extends('layouts.app')

@section('content')
<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1 class="h3 mb-0">Learning Resource Evidence Credibility Verification Reviews</h1>
        <a href="{{ route('learning-resource-evidence-credibility-verification-reviews.index') }}" class="btn btn-outline-secondary">Back to list</a>
    </div>
    <div class="card border-0 shadow-sm"><div class="card-body">
        <h2 class="h5">{{ $record->title }}</h2>
        <p class="text-muted">{{ $record->description ?: 'No description provided.' }}</p>
        <dl class="row mb-0">
            <dt class="col-sm-3">Status</dt><dd class="col-sm-9">{{ ucfirst($record->status) }}</dd>
            <dt class="col-sm-3">Score</dt><dd class="col-sm-9">{{ $record->score ?? 'Not scored' }}</dd>
            <dt class="col-sm-3">Review notes</dt><dd class="col-sm-9">{{ $record->review_notes ?: '—' }}</dd>
            <dt class="col-sm-3">Reviewed at</dt><dd class="col-sm-9">{{ $record->reviewed_at?->format('d M Y, H:i') ?? '—' }}</dd>
            <dt class="col-sm-3">Created</dt><dd class="col-sm-9">{{ $record->created_at?->format('d M Y, H:i') }}</dd>
        </dl>
    </div></div>
</div>
@endsection
