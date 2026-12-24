@extends('layouts.app')
@section('content')
<div class="container py-4">
    <h2>My Session Report</h2>
    <p class="text-muted">A summary of your instructor session activity.</p>
    <div class="row g-3 mb-4">
        @foreach([['Total sessions',$total],['Completed',$completed],['Cancelled',$cancelled],['Checked in',$checkedIn]] as $metric)
        <div class="col-6 col-lg-3"><div class="card h-100"><div class="card-body"><div class="text-muted small">{{ $metric[0] }}</div><div class="fs-3 fw-semibold">{{ $metric[1] }}</div></div></div></div>
        @endforeach
    </div>
    <h5>Session details</h5>
    @forelse($sessions as $session)
    <div class="card mb-2"><div class="card-body d-flex justify-content-between flex-wrap gap-2">
        <div><strong>Booking #{{ $session->id }}</strong>
            <div class="small text-muted">Created {{ \Illuminate\Support\Carbon::parse($session->created_at)->format('d M Y') }}</div>
            @if(!empty($session->starts_at))<div class="small">{{ \Illuminate\Support\Carbon::parse($session->starts_at)->format('d M Y, h:i A') }}</div>@endif
            @if(!empty($session->checked_in_at))<div class="small text-success">Checked in {{ \Illuminate\Support\Carbon::parse($session->checked_in_at)->format('d M Y, h:i A') }}</div>@endif
        </div>
        <span class="badge bg-secondary align-self-start">{{ ucfirst(str_replace('_',' ',$session->status ?? 'unknown')) }}</span>
    </div></div>
    @empty<div class="alert alert-light border">No session records found.</div>@endforelse
    {{ $sessions->links() }}
</div>
@endsection
