@extends('layouts.app')
@section('content')
<div class="container py-4">
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-3">
        <div><h2 class="mb-1">Session Calendar</h2><p class="text-muted mb-0">Your scheduled instructor sessions.</p></div>
        <form method="GET" class="d-flex gap-2">
            <input type="month" name="month" class="form-control" value="{{ request('month', $start->format('Y-m')) }}">
            <button class="btn btn-primary">View</button>
        </form>
    </div>
    @forelse($bookings as $booking)
        <div class="card mb-2"><div class="card-body d-flex flex-wrap justify-content-between gap-2">
            <div><strong>{{ \Illuminate\Support\Carbon::parse($booking->starts_at)->format('d M Y, h:i A') }}</strong>
            <div class="small text-muted">Learner #{{ $booking->learner_id ?? '—' }}</div></div>
            <span class="badge bg-secondary align-self-start">{{ ucfirst(str_replace('_',' ', $booking->status)) }}</span>
        </div></div>
    @empty
        <div class="alert alert-light border">No sessions found for this month.</div>
    @endforelse
</div>
@endsection
