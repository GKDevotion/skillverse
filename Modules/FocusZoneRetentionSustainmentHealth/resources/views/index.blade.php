@extends('layouts.app')

@section('content')
<div class="container py-4">
    <h1 class="h3">Retention Sustainment Health</h1>
    <p class="text-muted">A personal operational snapshot of checkpoints and issues affecting sustained outcomes.</p>
    <div class="row g-3 mb-4">
        <div class="col-sm-6 col-lg-3"><div class="card h-100"><div class="card-body"><div class="text-muted">Checkpoints</div><div class="display-6">{{ $checkpoints['total'] }}</div><small>Completed: {{ $checkpoints['completed'] }} · Missed: {{ $checkpoints['missed'] }}</small></div></div></div>
        <div class="col-sm-6 col-lg-3"><div class="card h-100"><div class="card-body"><div class="text-muted">Overdue checkpoints</div><div class="display-6">{{ $checkpoints['overdue'] }}</div><small>Still marked scheduled</small></div></div></div>
        <div class="col-sm-6 col-lg-3"><div class="card h-100"><div class="card-body"><div class="text-muted">Open / mitigating issues</div><div class="display-6">{{ $issues['open'] + $issues['mitigating'] }}</div><small>Of {{ $issues['total'] }} recorded issues</small></div></div></div>
        <div class="col-sm-6 col-lg-3"><div class="card h-100"><div class="card-body"><div class="text-muted">High / critical active issues</div><div class="display-6">{{ $issues['high'] + $issues['critical'] }}</div><small>Past target: {{ $issues['past_target'] }}</small></div></div></div>
    </div>
    <div class="card"><div class="card-body">
        <h2 class="h5">Status details</h2>
        <p class="mb-1">Scheduled checkpoints: <strong>{{ $checkpoints['scheduled'] }}</strong></p>
        <p class="mb-1">Resolved issues: <strong>{{ $issues['resolved'] }}</strong></p>
        <p class="text-muted small mb-0">This dashboard summarizes manually entered records for the signed-in user. It is not an automated compliance assessment.</p>
    </div></div>
</div>
@endsection
