@extends('layouts.app')

@section('content')
<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <div><h1 class="h4 mb-1">Purchase Order Status History</h1><div class="text-muted">{{ $order->order_number ?? ('Order #'.$order->id) }}</div></div>
        <a href="{{ url()->previous() }}" class="btn btn-outline-secondary btn-sm">Back</a>
    </div>
    @if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
    <div class="card mb-4"><div class="card-body">
        <form method="POST" action="{{ route('focus-zone-po-status-history.store', $order) }}">
            @csrf
            <div class="row g-2">
                <div class="col-md-3"><label class="form-label">Recorded status</label><input name="new_status" class="form-control" maxlength="40" required placeholder="e.g. sent, confirmed, received" value="{{ old('new_status') }}"></div>
                <div class="col-md-7"><label class="form-label">Reason / update</label><input name="reason" class="form-control" maxlength="2000" value="{{ old('reason') }}"></div>
                <div class="col-md-2 d-flex align-items-end"><button class="btn btn-primary w-100">Record</button></div>
            </div>
            <small class="text-muted">This creates an audit entry only. It does not change the order's actual status.</small>
        </form>
    </div></div>
    <div class="card"><div class="table-responsive"><table class="table table-striped mb-0">
        <thead><tr><th>Date</th><th>Previous</th><th>Recorded status</th><th>Reason</th></tr></thead>
        <tbody>
        @forelse($history as $entry)
            <tr><td>{{ $entry->changed_at?->format('d M Y H:i') }}</td><td>{{ $entry->old_status ?: '—' }}</td><td>{{ $entry->new_status }}</td><td>{{ $entry->reason ?: '—' }}</td></tr>
        @empty<tr><td colspan="4" class="text-center text-muted py-4">No status history recorded.</td></tr>@endforelse
        </tbody>
    </table></div></div>
</div>
@endsection
