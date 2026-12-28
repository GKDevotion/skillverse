@extends('layouts.app')
@section('content')
<div class="container py-4">
    <h1 class="h3 mb-1">Sustainment Insights</h1>
    <p class="text-muted mb-4">A read-only snapshot of evidence, reviews, checkpoints and unresolved issues.</p>
    <div class="row g-3">
        @foreach([
            ['Evidence records', $evidence],
            ['Review records', $reviews],
            ['Checkpoints', $checkpoints],
            ['Issue records', $issues],
            ['Overdue checkpoints', $overdueCheckpoints],
            ['Open issues', $openIssues],
        ] as [$label, $value])
        <div class="col-6 col-lg-4"><div class="card h-100"><div class="card-body"><div class="text-muted small">{{ $label }}</div><div class="display-6 fw-semibold">{{ $value }}</div></div></div></div>
        @endforeach
    </div>
    <div class="alert alert-info mt-4 mb-0">Counts are scoped to your account. Missing optional module tables are treated as zero; install the related modules to populate all indicators.</div>
</div>
@endsection
