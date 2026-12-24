@extends('layouts.app')
@section('content')
<div class="container py-4">
    <h2 class="mb-1">My Session History</h2>
    <p class="text-muted">Review your instructor bookings and session status.</p>
    @forelse($sessions as $session)
        <div class="card mb-2"><div class="card-body d-flex flex-wrap justify-content-between gap-3">
            <div>
                <strong>Session booking #{{ $session->id }}</strong>
                <div class="small text-muted mt-1">
                    @if(!empty($session->starts_at))
                        {{ \Illuminate\Support\Carbon::parse($session->starts_at)->format('d M Y, h:i A') }}
                    @else
                        Booking created {{ \Illuminate\Support\Carbon::parse($session->created_at)->format('d M Y') }}
                    @endif
                </div>
                @if(!empty($session->checked_in_at))
                    <div class="small text-success mt-1">Checked in: {{ \Illuminate\Support\Carbon::parse($session->checked_in_at)->format('d M Y, h:i A') }}</div>
                @endif
            </div>
            <span class="badge bg-secondary align-self-start">{{ ucfirst(str_replace('_',' ', $session->status ?? 'unknown')) }}</span>
        </div></div>
    @empty
        <div class="alert alert-light border">You do not have any session bookings yet.</div>
    @endforelse
    {{ $sessions->links() }}
</div>
@endsection
