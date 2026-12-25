@extends('layouts.app')

@section('content')
<div class="container py-4">
    <h1 class="h3 mb-3">Dispute Archive Activity</h1>
    <div class="card"><div class="card-body">
        @forelse($activities as $activity)
            <div class="border-bottom py-3">
                <div class="d-flex justify-content-between flex-wrap">
                    <strong>{{ ucfirst($activity->action) }} · Dispute #{{ $activity->dispute_id }}</strong>
                    <span class="text-muted small">{{ $activity->occurred_at?->format('d M Y, h:i A') }}</span>
                </div>
                @if($activity->reason)<div class="small text-muted">{{ str_replace('_', ' ', ucfirst($activity->reason)) }}</div>@endif
                @if($activity->note)<p class="mb-0 mt-1">{{ $activity->note }}</p>@endif
            </div>
        @empty
            <p class="text-muted mb-0">No archive activity has been recorded yet.</p>
        @endforelse
        {{ $activities->links() }}
    </div></div>
</div>
@endsection
