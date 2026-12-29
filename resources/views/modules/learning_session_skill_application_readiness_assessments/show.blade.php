@extends('layouts.app')
@section('content')
<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1 class="h4">Learning Session Skill Application Readiness Assessments</h1>
        <a class="btn btn-primary" href="{{ route('learning-session-skill-application-readiness-assessments.edit', $record) }}">Edit</a>
    </div>
    <div class="card"><div class="card-body">
        <h2 class="h5">{{ $record->title ?: 'Untitled' }}</h2>
        <p>{{ $record->review_notes ?: 'No notes provided.' }}</p>
        <p><strong>Rating:</strong> {{ $record->rating ?? 'Not rated' }}</p>
        <p><strong>Status:</strong> {{ str_replace('_', ' ', ucfirst($record->status)) }}</p>
        <p><strong>Created:</strong> {{ $record->created_at?->format('d M Y, h:i A') }}</p>
    </div></div>
</div>
@endsection
