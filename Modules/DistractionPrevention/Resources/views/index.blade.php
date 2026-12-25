@extends('layouts.app')

@section('content')
<div class="container py-4">
    <h1 class="h3 mb-1">Distraction Prevention Report</h1>
    <p class="text-muted mb-4">A private 30-day view of recurring triggers and the strategies you have saved.</p>

    <div class="row g-3 mb-4">
        <div class="col-md-6"><div class="card border-0 shadow-sm h-100"><div class="card-body"><div class="text-muted small">Trigger entries</div><div class="display-6">{{ $triggerCount }}</div></div></div></div>
        <div class="col-md-6"><div class="card border-0 shadow-sm h-100"><div class="card-body"><div class="text-muted small">Recorded occurrences</div><div class="display-6">{{ $occurrences }}</div></div></div></div>
    </div>

    <div class="row g-3">
        <div class="col-lg-6"><div class="card border-0 shadow-sm h-100"><div class="card-body">
            <h2 class="h5">Most frequent triggers</h2>
            @forelse($topTriggers as $trigger)
                <div class="d-flex justify-content-between border-bottom py-2"><span>{{ $trigger->trigger_name }}</span><strong>{{ $trigger->total_occurrences }}</strong></div>
            @empty <p class="text-muted">No trigger data recorded in this period.</p> @endforelse
            <a class="btn btn-sm btn-outline-primary mt-3" href="{{ route('distraction-triggers.index') }}">Manage triggers</a>
        </div></div></div>

        <div class="col-lg-6"><div class="card border-0 shadow-sm h-100"><div class="card-body">
            <h2 class="h5">Active prevention strategies</h2>
            @forelse($activeStrategies as $strategy)
                <div class="border-bottom py-2"><strong>{{ $strategy->title }}</strong>@if($strategy->description)<div class="small text-muted">{{ $strategy->description }}</div>@endif</div>
            @empty <p class="text-muted">No active strategies saved yet.</p> @endforelse
            <a class="btn btn-sm btn-outline-primary mt-3" href="{{ route('distraction-strategies.index') }}">Manage strategies</a>
        </div></div></div>
    </div>

    <div class="card border-0 shadow-sm mt-3"><div class="card-body">
        <h2 class="h5">Active trigger watchlist</h2>
        @forelse($activeTriggers as $trigger)
            <div class="d-flex justify-content-between border-bottom py-2"><span>{{ $trigger->trigger_name }}</span><span class="small text-muted">{{ \Illuminate\Support\Carbon::parse($trigger->noticed_on)->format('d M Y') }}</span></div>
        @empty <p class="text-muted mb-0">No active triggers.</p> @endforelse
    </div></div>
    <p class="small text-muted mt-3 mb-0">This report summarizes self-entered records; it does not detect distractions automatically or establish causation.</p>
</div>
@endsection
