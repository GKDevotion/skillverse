@extends('layouts.app')

@section('content')
<div class="container py-4">
    <h1 class="h3 mb-3">Dispute Legal Holds</h1>
    @if(session('success')) <div class="alert alert-success">{{ session('success') }}</div> @endif
    <div class="card"><div class="card-body">
        @forelse($holds as $hold)
            <div class="border-bottom py-3">
                <div class="d-flex justify-content-between flex-wrap">
                    <strong>Archive #{{ $hold->archive_id }} · {{ ucfirst($hold->status) }}</strong>
                    <span>{{ $hold->started_on?->format('d M Y') }}</span>
                </div>
                <div>{{ str_replace('_', ' ', ucfirst($hold->hold_reason)) }} @if($hold->hold_reference) · Ref: {{ $hold->hold_reference }} @endif</div>
                @if($hold->details)<p class="mb-2">{{ $hold->details }}</p>@endif
                @if($hold->status === 'active')
                    <form method="POST" action="{{ route('focus-zone.dispute-legal-holds.release', $hold->id) }}" class="d-flex gap-2 flex-wrap">
                        @csrf @method('PUT')
                        <input class="form-control" style="max-width:180px" type="date" name="released_on" required>
                        <button class="btn btn-sm btn-outline-primary">Mark released</button>
                    </form>
                @elseif($hold->released_on)
                    <small class="text-muted">Released {{ $hold->released_on->format('d M Y') }}</small>
                @endif
            </div>
        @empty <p class="text-muted mb-0">No legal holds recorded.</p> @endforelse
        {{ $holds->links() }}
    </div></div>
</div>
@endsection
