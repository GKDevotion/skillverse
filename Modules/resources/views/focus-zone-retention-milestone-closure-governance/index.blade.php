@extends('layouts.app')
@section('content')
<div class="container py-4">
    <h1 class="h3 mb-1">Milestone Closure Governance</h1>
    <p class="text-muted mb-4">A consolidated view of handover, archive, approval and exception records across the closure workflow.</p>
    <div class="row g-3 mb-4">
        @foreach(['handoffs'=>'Handover records','archive'=>'Archive records','approvals'=>'Approval requests','exceptions'=>'Closure exceptions','reopens'=>'Reopen requests','lessons'=>'Lessons learned'] as $key=>$label)
        <div class="col-sm-6 col-lg-4"><div class="card h-100"><div class="card-body">
            <div class="small text-muted">{{ $label }}</div><div class="display-6">{{ $available[$key] ? $metrics[$key] : '—' }}</div>
            <div class="small text-muted">{{ $available[$key] ? 'Your records' : 'Package not installed' }}</div>
        </div></div></div>
        @endforeach
    </div>
    <h2 class="h5 mb-3">Items requiring attention</h2>
    <div class="row g-3">
        <div class="col-md-3"><div class="card h-100"><div class="card-body"><div class="small text-muted">Open exceptions</div><div class="h2 mb-0">{{ $openExceptions ?? '—' }}</div></div></div></div>
        <div class="col-md-3"><div class="card h-100"><div class="card-body"><div class="small text-muted">Pending approvals</div><div class="h2 mb-0">{{ $pendingApprovals ?? '—' }}</div></div></div></div>
        <div class="col-md-3"><div class="card h-100"><div class="card-body"><div class="small text-muted">Handoffs awaiting completion</div><div class="h2 mb-0">{{ $handoffsAwaiting ?? '—' }}</div></div></div></div>
        <div class="col-md-3"><div class="card h-100"><div class="card-body"><div class="small text-muted">Archive reviews due</div><div class="h2 mb-0">{{ $archiveReviewsDue ?? '—' }}</div></div></div></div>
    </div>
    <div class="alert alert-light border mt-4 mb-0">Metrics are based on records owned by the signed-in user. A dash means the related package table is not installed yet.</div>
</div>
@endsection
