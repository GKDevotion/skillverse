@extends('layouts.app')

@section('content')
<div class="container py-4">
    <a href="{{ route('learning-resource-analytical-reasoning-development-assessments.index') }}" class="btn btn-sm btn-outline-secondary mb-3">Back to list</a>
    <div class="card border-0 shadow-sm"><div class="card-body">
        <h1 class="h3">{{ $record->title ?: 'Untitled record' }}</h1>
        <p class="text-muted">{{ $record->description ?: 'No description provided.' }}</p>
        <dl class="row mb-0">
            <dt class="col-sm-3">Status</dt><dd class="col-sm-9">{{ ucfirst($record->status) }}</dd>
            <dt class="col-sm-3">Score</dt><dd class="col-sm-9">{{ $record->score ?? 'Not assessed' }}</dd>
            <dt class="col-sm-3">Review notes</dt><dd class="col-sm-9">{{ $record->review_notes ?? '—' }}</dd>
        </dl>
    </div></div>
</div>
@endsection
