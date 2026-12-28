@extends('layouts.app')
@section('content')
<div class="container py-4">
    <h1 class="h3 mb-1">Governance Review Dashboard</h1>
    <p class="text-muted mb-4">Review schedule and finding status for your account.</p>
    <div class="row g-3">
        @foreach(['Planned reviews'=>'planned_reviews','Active reviews'=>'active_reviews','Completed reviews'=>'completed_reviews','Open findings'=>'open_findings','Critical findings'=>'critical_findings','Overdue findings'=>'overdue_findings'] as $label=>$key)
        <div class="col-sm-6 col-xl-4"><div class="card h-100"><div class="card-body"><div class="text-muted small">{{ $label }}</div><div class="display-6">{{ number_format($metrics[$key]) }}</div></div></div></div>
        @endforeach
    </div>
    <div class="alert alert-info mt-4 mb-0">This is a read-only dashboard. Update the review schedule and findings registers to refresh these totals.</div>
</div>
@endsection
