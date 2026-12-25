@extends('layouts.app')

@section('content')
<div class="container py-4">
    <h1 class="h3 mb-2">Archive Compliance Snapshot</h1>
    <p class="text-muted">A personal operational overview of archive reviews and recorded holds. This is not a legal compliance certification.</p>
    <div class="row g-3">
        <div class="col-md-3"><div class="card h-100"><div class="card-body"><div class="text-muted">Active archive entries</div><div class="display-6">{{ $total }}</div></div></div></div>
        <div class="col-md-3"><div class="card h-100"><div class="card-body"><div class="text-muted">Entries with active holds</div><div class="display-6">{{ $heldCount }}</div></div></div></div>
        <div class="col-md-3"><div class="card h-100"><div class="card-body"><div class="text-muted">Disposal candidates protected by holds</div><div class="display-6">{{ $protectedCandidates }}</div></div></div></div>
        <div class="col-md-3"><div class="card h-100"><div class="card-body"><div class="text-muted">Disposal candidates without recorded holds</div><div class="display-6">{{ $unheldCandidates }}</div></div></div></div>
    </div>
    <div class="alert alert-warning mt-4 mb-0">Do not delete records based solely on this dashboard. Confirm retention obligations, legal holds and applicable law with an authorized professional.</div>
</div>
@endsection
