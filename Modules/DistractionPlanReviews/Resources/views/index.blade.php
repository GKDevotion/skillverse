@extends('layouts.app')

@section('content')
<div class="container py-4">
    <h1 class="h3 mb-1">Weekly Prevention Plan Review</h1>
    <p class="text-muted mb-4">Review the actions you have created and the practice you have recorded.</p>
    <div class="row g-3 mb-4">
        <div class="col-6 col-lg-3"><div class="card border-0 shadow-sm h-100"><div class="card-body"><div class="small text-muted">Active plans</div><div class="display-6">{{ $activeCount }}</div></div></div></div>
        <div class="col-6 col-lg-3"><div class="card border-0 shadow-sm h-100"><div class="card-body"><div class="small text-muted">Completed plans</div><div class="display-6">{{ $completedCount }}</div></div></div></div>
        <div class="col-6 col-lg-3"><div class="card border-0 shadow-sm h-100"><div class="card-body"><div class="small text-muted">Plans practised this week</div><div class="display-6">{{ $practisedThisWeek }}</div></div></div></div>
        <div class="col-6 col-lg-3"><div class="card border-0 shadow-sm h-100"><div class="card-body"><div class="small text-muted">Total practice records</div><div class="display-6">{{ $totalPractice }}</div></div></div></div>
    </div>
    <div class="card border-0 shadow-sm"><div class="card-body">
        <h2 class="h5">Your action plan review</h2>
        @forelse($plans as $plan)
            <div class="border-bottom py-3">
                <div class="d-flex justify-content-between gap-2"><strong>{{ $plan->title }}</strong><span class="badge bg-light text-dark">{{ ucfirst($plan->status) }}</span></div>
                @if($plan->when_to_use)<div class="small text-muted">Use when: {{ $plan->when_to_use }}</div>@endif
                <div class="small text-muted">Practised {{ $plan->completion_count }} time(s) · Last practice: {{ $plan->last_completed_at ? \Illuminate\Support\Carbon::parse($plan->last_completed_at)->format('d M Y, h:i A') : 'Not yet recorded' }}</div>
            </div>
        @empty<p class="text-muted mb-0">Create an action plan to begin your review.</p>@endforelse
        <a href="{{ route('distraction-action-plans.index') }}" class="btn btn-outline-primary btn-sm mt-3">Manage action plans</a>
    </div></div>
    <p class="small text-muted mt-3">Practice counts are self-reported. A plan is counted as practised this week when its latest recorded practice falls within the last seven days.</p>
</div>
@endsection
