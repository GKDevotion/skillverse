@extends('layouts.app')

@section('content')
<div class="container py-4">
    <h1 class="h3 mb-4">Dispute Archive Insights</h1>
    <div class="row g-3 mb-4">
        <div class="col-md-4"><div class="card h-100"><div class="card-body"><div class="text-muted">All archive records</div><div class="display-6">{{ $total }}</div></div></div></div>
        <div class="col-md-4"><div class="card h-100"><div class="card-body"><div class="text-muted">Currently archived</div><div class="display-6">{{ $active }}</div></div></div></div>
        <div class="col-md-4"><div class="card h-100"><div class="card-body"><div class="text-muted">Restored</div><div class="display-6">{{ $restored }}</div></div></div></div>
    </div>
    <div class="row g-3">
        <div class="col-lg-6"><div class="card h-100"><div class="card-header">Archive reasons</div><div class="card-body">
            @forelse($reasons as $reason => $count)
                <div class="d-flex justify-content-between border-bottom py-2"><span>{{ str_replace('_', ' ', ucfirst($reason)) }}</span><strong>{{ $count }}</strong></div>
            @empty <p class="text-muted mb-0">No archive activity yet.</p> @endforelse
        </div></div></div>
        <div class="col-lg-6"><div class="card h-100"><div class="card-header">Monthly archive activity (last 6 months)</div><div class="card-body">
            @forelse($monthly as $row)
                <div class="d-flex justify-content-between border-bottom py-2"><span>{{ \Carbon\Carbon::createFromFormat('Y-m', $row->month_key)->format('M Y') }}</span><strong>{{ $row->total }}</strong></div>
            @empty <p class="text-muted mb-0">No archive activity in this period.</p> @endforelse
        </div></div></div>
    </div>
</div>
@endsection
