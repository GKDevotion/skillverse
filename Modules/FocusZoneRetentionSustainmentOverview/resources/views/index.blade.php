@extends('layouts.app')

@section('content')
<div class="container py-4">
    <h1 class="h3">Retention Sustainment Overview</h1>
    <p class="text-muted">A personal snapshot of post-closure reviews and actions intended to maintain results.</p>
    <div class="row g-3 mb-4">
        <div class="col-sm-6 col-lg-3"><div class="card h-100"><div class="card-body"><div class="text-muted">Post-closure reviews</div><div class="display-6">{{ $reviews['total'] }}</div><small>Completed: {{ $reviews['completed'] }} · In progress: {{ $reviews['in_progress'] }}</small></div></div></div>
        <div class="col-sm-6 col-lg-3"><div class="card h-100"><div class="card-body"><div class="text-muted">Sustainment actions</div><div class="display-6">{{ $actions['total'] }}</div><small>Active: {{ $actions['active'] }} · Planned: {{ $actions['planned'] }}</small></div></div></div>
        <div class="col-sm-6 col-lg-3"><div class="card h-100"><div class="card-body"><div class="text-muted">Overdue actions</div><div class="display-6">{{ $actions['overdue'] }}</div><small>Planned or active with past target date</small></div></div></div>
        <div class="col-sm-6 col-lg-3"><div class="card h-100"><div class="card-body"><div class="text-muted">Completed actions</div><div class="display-6">{{ $actions['completed'] }}</div><small>Marked completed by you</small></div></div></div>
    </div>
    <div class="card"><div class="card-body">
        <h2 class="h5">Operational notes</h2>
        <p class="mb-1">Deferred reviews: <strong>{{ max(0, $reviews['total'] - $reviews['planned'] - $reviews['in_progress'] - $reviews['completed']) }}</strong></p>
        <p class="mb-1">Paused actions: <strong>{{ $actions['paused'] }}</strong></p>
        <p class="text-muted small mb-0">This is a read-only summary of the signed-in user's records. It does not independently certify that a milestone remains compliant or effective.</p>
    </div></div>
</div>
@endsection
