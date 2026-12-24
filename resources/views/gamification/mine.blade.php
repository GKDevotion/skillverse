@extends('layouts.app')
@section('content')
<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-4"><div><p class="small text-muted mb-1">Your learning achievements</p><h1 class="h3 mb-0">My rewards</h1></div><div class="text-end"><div class="display-6 fw-semibold">{{ number_format($total) }}</div><small class="text-muted">Total points</small></div></div>
    <h2 class="h5 mb-3">Badges earned</h2>
    <div class="row g-3 mb-5">
        @forelse($badges as $badge)<div class="col-6 col-md-3"><div class="card border-0 shadow-sm h-100"><div class="card-body"><div class="fs-3 mb-2">🏅</div><div class="fw-semibold">{{ $badge->name }}</div><small class="text-muted">{{ $badge->description }}</small></div></div></div>
        @empty<div class="col-12 text-muted">Keep learning to unlock your first badge.</div>@endforelse
    </div>
    <h2 class="h5 mb-3">Points history</h2>
    <div class="list-group">
        @forelse($transactions as $transaction)<div class="list-group-item d-flex justify-content-between"><div><div class="fw-semibold">{{ $transaction->description ?? ucfirst($transaction->source_type) }}</div><small class="text-muted">{{ $transaction->created_at->format('M d, Y H:i') }}</small></div><span class="fw-semibold {{ $transaction->points >= 0 ? 'text-success' : 'text-danger' }}">{{ $transaction->points > 0 ? '+' : '' }}{{ $transaction->points }}</span></div>
        @empty<div class="list-group-item text-muted">No points activity yet.</div>@endforelse
    </div><div class="mt-3">{{ $transactions->links() }}</div>
</div>
@endsection
