@extends('layouts.app')

@section('content')
<div class="container py-4">
    <h1 class="h3 mb-4">Dispute Resolution Quality</h1>
    <div class="row g-3 mb-4">
        <div class="col-md-6"><div class="card h-100"><div class="card-body">
            <div class="text-muted">Submitted reviews</div><div class="display-6">{{ $reviewCount }}</div>
        </div></div></div>
        <div class="col-md-6"><div class="card h-100"><div class="card-body">
            <div class="text-muted">Average review score</div><div class="display-6">{{ number_format($averageScore, 2) }}/5</div>
        </div></div></div>
    </div>
    <div class="row g-3">
        <div class="col-lg-6"><div class="card h-100"><div class="card-header">Resolution quality</div><div class="card-body">
            @forelse($qualityBreakdown as $label => $total)
                <div class="d-flex justify-content-between border-bottom py-2"><span>{{ str_replace('_', ' ', ucfirst($label)) }}</span><strong>{{ $total }}</strong></div>
            @empty <p class="text-muted mb-0">No reviews yet.</p> @endforelse
        </div></div></div>
        <div class="col-lg-6"><div class="card h-100"><div class="card-header">Reopen request status</div><div class="card-body">
            @forelse($reopenBreakdown as $label => $total)
                <div class="d-flex justify-content-between border-bottom py-2"><span>{{ ucfirst($label) }}</span><strong>{{ $total }}</strong></div>
            @empty <p class="text-muted mb-0">No reopen requests yet.</p> @endforelse
        </div></div></div>
    </div>
</div>
@endsection
