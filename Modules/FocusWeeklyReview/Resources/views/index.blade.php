@extends('layouts.app')

@section('content')
<div class="container py-4">
    <h1 class="h3 mb-1">Weekly Focus Review</h1>
    <p class="text-muted mb-4">Your personal focus activity and environment preparation over the last seven days.</p>
    <div class="row g-3 mb-4">
        <div class="col-6 col-lg-3"><div class="card border-0 shadow-sm h-100"><div class="card-body"><div class="small text-muted">Focus minutes</div><div class="display-6">{{ $focusMinutes }}</div></div></div></div>
        <div class="col-6 col-lg-3"><div class="card border-0 shadow-sm h-100"><div class="card-body"><div class="small text-muted">Focus sessions</div><div class="display-6">{{ $focusSessions }}</div></div></div></div>
        <div class="col-6 col-lg-3"><div class="card border-0 shadow-sm h-100"><div class="card-body"><div class="small text-muted">Environment check days</div><div class="display-6">{{ $checkDays }}</div></div></div></div>
        <div class="col-6 col-lg-3"><div class="card border-0 shadow-sm h-100"><div class="card-body"><div class="small text-muted">Checklist completion</div><div class="display-6">{{ $averageCompletion === null ? '—' : $averageCompletion.'%' }}</div></div></div></div>
    </div>
    <div class="card border-0 shadow-sm"><div class="card-body">
        <h2 class="h5">Daily environment checks</h2>
        @forelse($checks as $check)
            <div class="d-flex justify-content-between align-items-center border-bottom py-3">
                <div><strong>{{ \Illuminate\Support\Carbon::parse($check->checked_on)->format('D, d M') }}</strong>@if($check->note)<div class="small text-muted">{{ $check->note }}</div>@endif</div>
                <span>{{ $check->items_checked }} / {{ $check->items_total }}</span>
            </div>
        @empty<p class="text-muted">No environment checks were recorded this week.</p>@endforelse
        <div class="mt-3"><a href="{{ route('focus-environment.index') }}" class="btn btn-outline-primary btn-sm">Open environment checklist</a></div>
    </div></div>
    <p class="small text-muted mt-3">Focus-session totals are based on your recorded study sessions. Environment checks are self-reported and are not a measurement of actual attention.</p>
</div>
@endsection
