@extends('layouts.app')

@section('content')
<div class="container py-4">
    <h1 class="h3 mb-1">Retention Governance Dashboard</h1>
    <p class="text-muted mb-4">A personal summary of governance exceptions and recorded decisions.</p>
    <div class="row g-3">
        @foreach([
            'Open exceptions'=>'open_exceptions',
            'Critical exceptions'=>'critical_exceptions',
            'Resolved exceptions'=>'closed_exceptions',
            'Approved decisions'=>'approved_decisions',
            'Pending decisions'=>'pending_decisions',
        ] as $label=>$key)
        <div class="col-sm-6 col-xl-4"><div class="card h-100"><div class="card-body"><div class="text-muted small">{{ $label }}</div><div class="display-6">{{ number_format($metrics[$key]) }}</div></div></div></div>
        @endforeach
    </div>
    <div class="alert alert-info mt-4 mb-0">This dashboard is a read-only summary. Manage records in the Governance Exceptions and Governance Decisions pages.</div>
</div>
@endsection
