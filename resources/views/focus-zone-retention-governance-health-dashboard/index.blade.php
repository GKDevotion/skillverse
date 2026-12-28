@extends('layouts.app')

@section('content')
<div class="container py-4">
    <h1 class="h3 mb-1">Governance Health</h1>
    <p class="text-muted mb-4">Personal snapshot of risk exposure and control readiness.</p>
    <div class="row g-3">
        @foreach([
            'Active risks'=>'active_risks',
            'Critical risks'=>'critical_risks',
            'Risks being mitigated'=>'mitigating_risks',
            'Implemented controls'=>'implemented_controls',
            'Ineffective controls'=>'ineffective_controls',
            'Control tests due'=>'tests_due',
        ] as $label=>$key)
        <div class="col-sm-6 col-xl-4"><div class="card h-100"><div class="card-body"><div class="text-muted small">{{ $label }}</div><div class="display-6">{{ number_format($metrics[$key]) }}</div></div></div></div>
        @endforeach
    </div>
    <div class="alert alert-info mt-4 mb-0">This dashboard is read-only. Update the Governance Risk Register and Governance Controls pages to change these figures.</div>
</div>
@endsection
