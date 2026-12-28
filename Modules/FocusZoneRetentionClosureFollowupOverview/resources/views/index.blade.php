@extends('layouts.app')

@section('content')
<div class="container py-4">
    <h1 class="h3">Closure Follow-up Overview</h1>
    <p class="text-muted">A personal summary of closure communications and post-closure follow-up workload.</p>
    <div class="row g-3 mb-4">
        <div class="col-sm-6 col-lg-3"><div class="card h-100"><div class="card-body"><div class="text-muted">Communications</div><div class="display-6">{{ $communications['total'] }}</div><small>Planned: {{ $communications['planned'] }} · Follow-up needed: {{ $communications['follow_up_needed'] }}</small></div></div></div>
        <div class="col-sm-6 col-lg-3"><div class="card h-100"><div class="card-body"><div class="text-muted">Follow-ups</div><div class="display-6">{{ $followups['total'] }}</div><small>Open: {{ $followups['open'] }} · In progress: {{ $followups['in_progress'] }}</small></div></div></div>
        <div class="col-sm-6 col-lg-3"><div class="card h-100"><div class="card-body"><div class="text-muted">Overdue follow-ups</div><div class="display-6">{{ $followups['overdue'] }}</div><small>Requires attention</small></div></div></div>
        <div class="col-sm-6 col-lg-3"><div class="card h-100"><div class="card-body"><div class="text-muted">Due in 7 days</div><div class="display-6">{{ $followups['due_soon'] }}</div><small>Open or in progress</small></div></div></div>
    </div>
    <div class="card"><div class="card-body">
        <h2 class="h5">Status summary</h2>
        <p class="mb-1">Completed follow-ups: <strong>{{ $followups['completed'] }}</strong></p>
        <p class="mb-1">Closed communication records: <strong>{{ $communications['closed'] }}</strong></p>
        <p class="text-muted small mb-0">This page is read-only. Counts are based on records owned by the signed-in user and available package tables.</p>
    </div></div>
</div>
@endsection
