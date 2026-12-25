@extends('layouts.app')

@section('content')
<div class="container py-4">
    <h1 class="h3 mb-3">Dispute Reopen Requests</h1>
    @if(session('success')) <div class="alert alert-success">{{ session('success') }}</div> @endif
    @if($errors->any()) <div class="alert alert-danger">{{ $errors->first() }}</div> @endif
    <div class="card"><div class="card-body">
        @forelse($requests as $item)
            <div class="border-bottom py-3">
                <div class="d-flex justify-content-between flex-wrap">
                    <strong>Dispute #{{ $item->dispute_id }}</strong>
                    <span class="badge bg-secondary">{{ ucfirst($item->status) }}</span>
                </div>
                <div>{{ str_replace('_', ' ', ucfirst($item->request_reason)) }}</div>
                <p class="mb-1">{{ $item->details }}</p>
                @if($item->decision_note)<small class="text-muted">Decision: {{ $item->decision_note }}</small>@endif
            </div>
        @empty
            <p class="text-muted mb-0">No reopen requests found.</p>
        @endforelse
        {{ $requests->links() }}
    </div></div>
</div>
@endsection
