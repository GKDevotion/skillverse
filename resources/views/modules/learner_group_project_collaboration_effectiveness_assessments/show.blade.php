@extends('layouts.app')

@section('content')
<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1 class="h3 mb-0">Learner Group Project Collaboration Effectiveness Assessments</h1>
        <a href="{{ route('learner-group-project-collaboration-effectiveness-assessments.index') }}" class="btn btn-outline-secondary">Back to list</a>
    </div>
    <div class="card"><div class="card-body">
        <h2 class="h5">{{ $record->title }}</h2>
        <p class="text-muted">{{ $record->description ?: 'No description provided.' }}</p>
        <dl class="row mb-0">
            <dt class="col-sm-3">Status</dt><dd class="col-sm-9">{{ ucfirst($record->status) }}</dd>
            <dt class="col-sm-3">Score</dt><dd class="col-sm-9">{{ $record->score ?? 'Not assessed' }}</dd>
            <dt class="col-sm-3">Review notes</dt><dd class="col-sm-9">{{ $record->review_notes ?: 'No review notes yet.' }}</dd>
            <dt class="col-sm-3">Created</dt><dd class="col-sm-9">{{ optional($record->created_at)->format('d M Y, h:i A') }}</dd>
        </dl>
    </div></div>
</div>
@endsection
