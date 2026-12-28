@extends('layouts.app')
@section('content')
<div class="container py-4">
    <h1 class="h3 mb-1">Continuous Improvement Insights</h1>
    <p class="text-muted mb-4">A read-only view of outcome measures and improvement delivery.</p>
    <div class="row g-3">
        @foreach([
            ['Outcome measures', $measures],
            ['Improvement opportunities', $opportunities],
            ['Implemented improvements', $implemented],
            ['Open high / critical priority', $highPriorityOpen],
            ['Measures below target', $belowTarget],
            ['Measures being tracked', $tracking],
        ] as [$label, $value])
        <div class="col-6 col-lg-4"><div class="card h-100"><div class="card-body"><div class="text-muted small">{{ $label }}</div><div class="display-6 fw-semibold">{{ $value }}</div></div></div></div>
        @endforeach
    </div>
    <div class="alert alert-info mt-4 mb-0">This dashboard summarizes manually recorded data. It does not calculate trends from external systems or trigger improvement workflows.</div>
</div>
@endsection
