@extends('layouts.app')
@section('content')
<div class="container py-4">
    <h1 class="h3 mb-1">Improvement Delivery Dashboard</h1>
    <p class="text-muted mb-4">A read-only snapshot of action plans and their recorded progress.</p>
    <div class="row g-3">
        @foreach([
            ['Total action plans', $totalPlans],
            ['Active action plans', $activePlans],
            ['Blocked action plans', $blockedPlans],
            ['Overdue action plans', $overduePlans],
            ['Completed action plans', $completedPlans],
            ['Progress updates', $totalUpdates],
        ] as [$label, $value])
        <div class="col-6 col-lg-4"><div class="card h-100"><div class="card-body"><div class="text-muted small">{{ $label }}</div><div class="display-6 fw-semibold">{{ $value }}</div></div></div></div>
        @endforeach
    </div>
    <div class="card mt-4"><div class="card-body"><div class="text-muted small">Most recent progress update</div><div class="h5 mb-0">{{ $latestUpdate ?: 'No progress updates recorded' }}</div></div></div>
    <div class="alert alert-info mt-4 mb-0">This dashboard reports manually entered records. It does not send reminders or update action plans automatically.</div>
</div>
@endsection
