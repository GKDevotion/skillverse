@extends('layouts.app')
@section('content')
<div class="container py-4">
    <h1 class="h3 mb-1">Improvement Governance Overview</h1>
    <p class="text-muted mb-4">A read-only summary of plans, reviews and captured lessons.</p>
    <div class="row g-3">
        @foreach([
            ['Action plans', $planCount],
            ['Completed plans', $completedPlans],
            ['Blocked plans', $blockedPlans],
            ['Overdue plans', $overduePlans],
            ['Plan reviews', $reviewCount],
            ['Lessons learned', $lessonsCount],
            ['Private lessons', $privateLessons],
        ] as [$label, $value])
        <div class="col-6 col-lg-3"><div class="card h-100"><div class="card-body"><div class="text-muted small">{{ $label }}</div><div class="display-6 fw-semibold">{{ $value }}</div></div></div></div>
        @endforeach
        <div class="col-6 col-lg-3"><div class="card h-100"><div class="card-body"><div class="text-muted small">Average review effectiveness</div><div class="display-6 fw-semibold">{{ $averageEffectiveness === null ? '—' : number_format((float) $averageEffectiveness, 1).'%' }}</div></div></div></div>
    </div>
    <div class="alert alert-info mt-4 mb-0">This is a personal governance snapshot. It does not publish account-visible lessons to other users or create formal approvals.</div>
</div>
@endsection
